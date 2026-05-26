<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = now()->timezone('Asia/Jakarta')->toDateString();
        $settings = \App\Helpers\AgingHelper::getSettings();
        $agingSettings = $settings; // alias untuk view (panel konfigurasi threshold)

        // 1. STATISTIK UTAMA (Sargable Aggregation)
        $statsQuery = Project::query();
        if ($user->isPTL()) {
            $statsQuery->where('ptl_id', $user->id);
        }

        $stats = $statsQuery->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'On Progress' THEN 1 ELSE 0 END) as on_progress,
            SUM(CASE WHEN status = 'Terkendala' THEN 1 ELSE 0 END) as terkendala,
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as selesai,
            SUM(CASE WHEN status != 'Selesai' AND created_on >= DATE_SUB(?, INTERVAL ? DAY) THEN 1 ELSE 0 END) as on_track,
            SUM(CASE WHEN status != 'Selesai' AND created_on < DATE_SUB(?, INTERVAL ? DAY) AND created_on >= DATE_SUB(?, INTERVAL ? DAY) THEN 1 ELSE 0 END) as warning,
            SUM(CASE WHEN status != 'Selesai' AND created_on < DATE_SUB(?, INTERVAL ? DAY) AND created_on >= DATE_SUB(?, INTERVAL ? DAY) THEN 1 ELSE 0 END) as critical,
            SUM(CASE WHEN status != 'Selesai' AND created_on < DATE_SUB(?, INTERVAL ? DAY) THEN 1 ELSE 0 END) as overdue
        ", [
            $today, $settings->warning_days,
            $today, $settings->warning_days, $today, $settings->critical_days,
            $today, $settings->critical_days, $today, $settings->overdue_days,
            $today, $settings->overdue_days
        ])->first();

        // 2. PROYEK UMUR TERTINGGI (TOP 10)
        $oldestQuery = Project::withAging()->with(['region', 'ptl'])->where('status', '!=', 'Selesai');
        if ($user->isPTL()) { $oldestQuery->where('ptl_id', $user->id); }
        $oldestProjects = $oldestQuery->orderByDesc('aging_days')->limit(10)->get();

        // 3. PROYEK OVERDUE (TOP 10) - Based on target_activation
        $overdueQuery = Project::withAging()->with(['region', 'ptl'])->where('status', '!=', 'Selesai')->where('target_activation', '<', $today);
        if ($user->isPTL()) { $overdueQuery->where('ptl_id', $user->id); }
        $overdueProjects = $overdueQuery->orderByRaw('DATEDIFF(?, target_activation) DESC', [$today])->limit(10)->get();

        // 4. DATA CHART PER PIC SUB BIDANG
        $picSubBidangData = Project::where('status', '!=', 'Selesai')
            ->whereNotNull('region_id')
            ->join('regions', 'projects.region_id', '=', 'regions.id')
            ->selectRaw('regions.name as region_name, COUNT(*) as count')
            ->groupBy('regions.name')
            ->pluck('count', 'region_name');

        // 5. DATA CHART STATUS
        $statusData = [
            'On Progress' => $stats->on_progress,
            'Terkendala' => $stats->terkendala,
            'Selesai' => $stats->selesai,
        ];

        // 6. DATA CHART KENDALA PA
        $paConstraintQuery = Project::where('status', '!=', 'Selesai')
            ->whereNotNull('pa_constraint')
            ->where('pa_constraint', '!=', '00 Tidak Ada Kendala');
        if ($user->isPTL()) { $paConstraintQuery->where('ptl_id', $user->id); }
        $paConstraintData = $paConstraintQuery->selectRaw('pa_constraint, COUNT(*) as count')
            ->groupBy('pa_constraint')
            ->orderByDesc('count')
            ->pluck('count', 'pa_constraint');

        // 7. TREN PENYELESAIAN PER BULAN
        $monthlyCompletion = Project::selectRaw('DATE_FORMAT(created_date, "%Y-%m") as month, COUNT(*) as count')
            ->whereNotNull('created_date')
            ->where('created_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $completionData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $months[] = now()->subMonths($i)->format('M Y');
            $completionData[] = $monthlyCompletion->where('month', $month)->first()?->count ?? 0;
        }

        // 8. MANAGER ANOMALI AUDIT TRAIL
        $anomaliProjects = collect();
        $targetRfsWarnings = collect();

        if ($user->isManager()) {
            $anomaliProjects = Project::withAging()->with(['updater:id,name', 'region', 'ptl'])
                ->where('status', '!=', 'Selesai')
                ->where(function ($q) {
                    $q->whereNull('pa_constraint')
                      ->orWhere('pa_constraint', '')
                      ->orWhereNull('target_rfs');
                })
                ->orderByDesc('aging_days')
                ->limit(50)
                ->get();

            $targetRfsWarnings = Project::withAging()->with(['region', 'ptl'])
                ->where('status', '!=', 'Selesai')
                ->where(function ($q) use ($today) {
                    $q->whereNull('target_rfs')
                      ->orWhere('target_rfs', '<', $today);
                })
                ->orderByDesc('aging_days')
                ->limit(30)
                ->get();
        }

        return view('dashboard.index', compact(
            'stats', 'oldestProjects', 'overdueProjects',
            'picSubBidangData', 'statusData', 'months', 'completionData',
            'paConstraintData', 'anomaliProjects', 'targetRfsWarnings',
            'agingSettings'
        ));
    }
}
