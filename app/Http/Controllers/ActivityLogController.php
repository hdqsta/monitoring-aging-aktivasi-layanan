<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('causer');

        // Filter by Search (description)
        if ($request->search) {
            $query->where('description', 'like', "%{$request->search}%");
        }

        // Filter by Category (log_name)
        if ($request->category) {
            $query->where('log_name', $request->category);
        }

        // Paginate logs
        $logs = $query->orderByDesc('created_at')->paginate(25)->withQueryString();

        // Get unique categories for filter dropdown
        $categories = ActivityLog::distinct()->whereNotNull('log_name')->pluck('log_name');

        return view('activity-logs.index', compact('logs', 'categories'));
    }
}
