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

        $query = Project::query();

        // Filter untuk PTL - hanya lihat proyek yang assigned ke PTL tersebut
        if ($user->isPTL() && $user->ptl_name) {
            $query->where('ptl_name', $user->ptl_name);
        }

        $projects = $query->get();

        // Statistik
       $stats = [
            'total' => $projects->count(),
            'on_progress' => $projects->where('status', 'On Progress')->count(),
            'terkendala' => $projects->where('status', 'Terkendala')->count(),
            'selesai' => $projects->where('status', 'Selesai')->count(),
            'on_track' => $projects->where('sla_status', 'On Track')->count(),
            'warning' => $projects->where('sla_status', 'Warning')->count(),
            'critical' => $projects->where('sla_status', 'Critical')->count(),
            'overdue' => $projects->where('sla_status', 'Overdue')->count(),
        ];

        // Proyek umur tertinggi (Top 10) - sorted by aging_days
        $oldestProjects = $projects
            ->where('status', '!=', 'Selesai')
            ->sortByDesc('aging_days')
            ->take(10);

        // Proyek overdue (Top 10) - disesuaikan dengan sla_status (AgingHelper)
        $overdueProjects = $projects
            ->where('sla_status', 'Overdue')
            ->sortByDesc('overdue_days')
            ->take(10);

        // Data chart per PIC Sub Bidang (Hanya proyek aktif)
        $picSubBidangData = $projects
            ->where('status', '!=', 'Selesai')
            ->filter(function($project) {
                return !empty($project->pic_sub_bidang);
            })->groupBy(function($project) {
                return ucwords(strtolower($project->pic_sub_bidang ?? 'Unknown'));
            })->map(function($group) {
                return $group->count();
            });

        // Data chart status
        $statusData = [
            'On Progress' => $projects->where('status', 'On Progress')->count(),
            'Terkendala' => $projects->where('status', 'Terkendala')->count(),
            'Selesai' => $projects->where('status', 'Selesai')->count(),
        ];

        // Data chart Kendala PA (dari pa_constraint) - sort descending by count
        $paConstraintData = $projects->filter(function($project) {
            return !empty($project->pa_constraint) && $project->pa_constraint !== '00 Tidak Ada Kendala';
        })->groupBy(function($project) {
            return $project->pa_constraint;
        })->map(function($group) {
            return $group->count();
        })->sortByDesc(function($count) {
            return $count;
        });

        // Data chart tren penyelesaian per bulan (6 bulan terakhir) - dari created_date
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

        return view('dashboard.index', compact('stats', 'oldestProjects', 'overdueProjects', 'picSubBidangData', 'statusData', 'months', 'completionData', 'paConstraintData'));
    }
}
