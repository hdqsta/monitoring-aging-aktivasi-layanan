<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get notifications for the authenticated user (JSON for AJAX dropdown).
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'PTL') {
            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
            ]);
        }

        $levelPriority = ['Overdue' => 3, 'Critical' => 2, 'Warning' => 1];

        $notifications = $user->notifications()
            ->get()
            ->sortBy([
                // Primary sort: level severity (highest first)
                fn ($a, $b) => ($levelPriority[$b->data['level'] ?? ''] ?? 0) <=> ($levelPriority[$a->data['level'] ?? ''] ?? 0),
                // Secondary sort: aging_days (highest first)
                fn ($a, $b) => ($b->data['aging_days'] ?? 0) <=> ($a->data['aging_days'] ?? 0),
            ])
            ->values()
            ->map(function ($notification) {
                $category = str_contains($notification->type, 'ManagerEscalationNotification') ? 'Atasan' : 'Sistem';
                return [
                    'id' => $notification->id,
                    'data' => $notification->data,
                    'read_at' => $notification->read_at,
                    'category' => $category,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'created_at_full' => $notification->created_at->translatedFormat('d M Y H:i'),
                ];
            });

        $unreadCount = $user->unreadNotifications()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(string $id)
    {
        $notification = Auth::user()
            ->notifications()
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notifikasi tidak ditemukan'], 404);
        }

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read for the authenticated user.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * RESET NOTIFIKASI SECARA DINAMIS (DIKETIK PTL DARI WEB):
     * Memungkinkan PTL membersihkan semua alert lama, mereset level tracking aging, dan meregenerasi alert terbaru.
     * Penjelasan Lengkap: cheatsheet_sidang.md -> Section 10 (Mekanisme Notifikasi & Manajemen Alert PTL)
     */
    public function resetPtlNotifications()
    {
        $user = Auth::user();

        // CTRL + / : Hanya role PTL yang diizinkan melakukan reset manual
        if ($user->role !== 'PTL') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // CTRL + / : 1. Hapus seluruh data notifikasi milik PTL ini dari tabel 'notifications'
        $user->notifications()->delete();

        // CTRL + / : 2. Reset penanda status ter-notifikasi (last_notified_level) agar scheduler bisa memicu ulang
        Project::where(function ($q) use ($user) {
            $q->where('ptl_id', $user->id)
              ->orWhereRaw('LOWER(TRIM(ptl_disposition)) = LOWER(TRIM(?))', [$user->name]);
        })
        ->whereNotNull('last_notified_level')
        ->update(['last_notified_level' => null]);

        // CTRL + / : 3. Panggil Artisan Command 'aging:update' secara sinkron dari Controller untuk meregenerasi notifikasi terupdate
        try {
            \Illuminate\Support\Facades\Artisan::call('aging:update');
            $message = "Notifikasi telah diperbarui dengan data proyek terbaru.";
        } catch (\Exception $e) {
            $message = "Notifikasi dibersihkan, namun gagal memicu update otomatis: " . $e->getMessage();
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * ESKALASI PROYEK ANOMALI OLEH MANAGER (IN-APP ESCALATION):
     * Manager mengirimkan alert eskalasi langsung ke PTL pemilik proyek jika mendeteksi kendala/RFS kosong.
     * Penjelasan Lengkap: cheatsheet_sidang.md -> Section 6 (In-App Notification) & Section 10
     */
    public function escalateProject(\Illuminate\Http\Request $request, Project $project)
    {
        $user = Auth::user();

        // CTRL + / : Otorisasi khusus untuk Manager
        if (!$user->isManager()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $ptl = $project->ptl;
        if (!$ptl) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak memiliki PTL yang ditugaskan.'], 400);
        }

        // CTRL + / : Deteksi alasan eskalasi (Kendala PA/RFS kosong, atau lewat target activation/RFS)
        $today = now()->timezone('Asia/Jakarta')->toDateString();
        $reasons = [];
        if (empty($project->pa_constraint)) {
            $reasons[] = 'Kendala PA Kosong';
        }
        if (empty($project->target_rfs)) {
            $reasons[] = 'Target RFS Kosong';
        }
        if ($project->target_activation && $project->target_activation->toDateString() < $today) {
            $reasons[] = 'Lewat Target Aktivasi';
        }
        if ($project->target_rfs && $project->target_rfs->toDateString() < $today) {
            $reasons[] = 'Lewat Target RFS';
        }
        if (empty($reasons)) {
            $reasons[] = 'Keterlambatan/Lainnya';
        }
        $reasonStr = implode(' dan ', $reasons);

        $notes = trim($request->input('notes') ?? '');
        $noteSuffix = $notes ? " Catatan tambahan: \"{$notes}\"" : "";

        // CTRL + / : Buat pesan eskalasi formal dengan atribusi nama Manager pengirim
        $message = "Manager {$user->name} meminta Anda segera memperbarui proyek {$project->project_number} ({$project->customer_name}) karena: {$reasonStr}.{$noteSuffix}";

        // CTRL + / : Kirim model notification ke database (ManagerEscalationNotification)
        $ptl->notify(new \App\Notifications\ManagerEscalationNotification($project, $user, $message));

        return response()->json([
            'success' => true,
            'message' => "Notifikasi eskalasi berhasil dikirim ke PTL {$ptl->name}."
        ]);
    }

    /**
     * Send in-app escalation notifications for all anomalous projects of a PTL.
     */
    public function escalateAllPtl(\Illuminate\Http\Request $request, string $ptlId)
    {
        $user = Auth::user();

        if (!$user->isManager()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $ptl = \App\Models\User::find($ptlId);
        if (!$ptl) {
            return response()->json(['success' => false, 'message' => 'PTL tidak ditemukan.'], 404);
        }

        $type = $request->input('type', 'anomali'); // 'anomali' or 'overdue'
        $today = now()->timezone('Asia/Jakarta')->toDateString();

        $query = Project::where('ptl_id', $ptl->id)
            ->where('status', '!=', 'Selesai');

        if ($type === 'overdue') {
            $query->where(function ($q) use ($today) {
                $q->where('target_activation', '<', $today)
                  ->orWhere('target_rfs', '<', $today);
            });
        } else {
            $query->where(function ($q) {
                $q->whereNull('pa_constraint')
                  ->orWhere('pa_constraint', '')
                  ->orWhereNull('target_rfs');
            });
        }

        $projects = $query->get();

        if ($projects->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Tidak ada proyek yang sesuai untuk PTL ini.'], 400);
        }

        $notes = trim($request->input('notes') ?? '');
        $noteSuffix = $notes ? " Catatan tambahan: \"{$notes}\"" : "";

        foreach ($projects as $project) {
            $reasons = [];
            if (empty($project->pa_constraint)) {
                $reasons[] = 'Kendala PA Kosong';
            }
            if (empty($project->target_rfs)) {
                $reasons[] = 'Target RFS Kosong';
            }
            if ($project->target_activation && $project->target_activation->toDateString() < $today) {
                $reasons[] = 'Lewat Target Aktivasi';
            }
            if ($project->target_rfs && $project->target_rfs->toDateString() < $today) {
                $reasons[] = 'Lewat Target RFS';
            }
            if (empty($reasons)) {
                $reasons[] = 'Keterlambatan/Lainnya';
            }
            $reasonStr = implode(' dan ', $reasons);

            $message = "Manager {$user->name} meminta Anda segera memperbarui proyek {$project->project_number} ({$project->customer_name}) karena: {$reasonStr}.{$noteSuffix}";

            $ptl->notify(new \App\Notifications\ManagerEscalationNotification($project, $user, $message));
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengirimkan " . $projects->count() . " notifikasi eskalasi ke PTL {$ptl->name}."
        ]);
    }
}
