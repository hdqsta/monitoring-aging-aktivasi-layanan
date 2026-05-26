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

        $notifications = $user->notifications()
            ->get()
            ->sortByDesc(function ($notification) {
                // Urutkan berdasarkan aging_days yang ada di dalam kolom data JSON
                return $notification->data['aging_days'] ?? 0;
            })
            ->take(20)
            ->values() // Reset index setelah sorting
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'data' => $notification->data,
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'created_at_full' => $notification->created_at->format('d M Y H:i'),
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
     * Reset notification level for projects owned by the authenticated PTL.
     * Clears last_notified_level so alerts can fire again for same level.
     */
    public function resetPtlNotifications()
    {
        $user = Auth::user();

        if ($user->role !== 'PTL') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // 1. Delete all notifications for this user from the notifications table
        $user->notifications()->delete();

        // 2. Reset last_notified_level on projects so alerts can fire again
        if ($user->region_id) {
            Project::where('region_id', $user->region_id)
                ->whereNotNull('last_notified_level')
                ->update(['last_notified_level' => null]);
        }

        // 3. Automatically run the aging:update command to regenerate valid notifications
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
}
