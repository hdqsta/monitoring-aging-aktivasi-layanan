<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProgressRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::withAging()->with(['region', 'ptl']);
        $today = now()->timezone('Asia/Jakarta')->toDateString();

        // Filter untuk PTL - hanya lihat proyek yang ditugaskan kepada PTL ini secara langsung
        if (auth()->user()->isPTL()) {
            $query->where(function($q) {
                $q->where('ptl_id', auth()->user()->id)
                  ->orWhereRaw('LOWER(TRIM(ptl_disposition)) = LOWER(TRIM(?))', [auth()->user()->name]);
            });
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('project_number', 'like', "%{$request->search}%")
                  ->orWhere('customer_name', 'like', "%{$request->search}%")
                  ->orWhere('product_name', 'like', "%{$request->search}%")
                  ->orWhereHas('ptl', function($q) use ($request) {
                      $q->where('name', 'like', "%{$request->search}%");
                  })
                  ->orWhere('ptl_disposition', 'like', "%{$request->search}%")
                  ->orWhere('address', 'like', "%{$request->search}%");
            });
        }

        // Filter by region_id
        if ($request->wilayah) {
            $query->whereHas('region', function($q) use ($request) {
                $q->where('name', $request->wilayah);
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->aging_level) {
            $settings = \App\Helpers\AgingHelper::getSettings();
            $warning = $settings->warning_days;
            $critical = $settings->critical_days;
            $overdue = $settings->overdue_days;

            // Exclude completed projects from aging filter
            $query->where('status', '!=', 'Selesai');

            if ($request->aging_level === 'On Track') {
                $query->whereRaw('DATE(created_on) >= DATE_SUB(?, INTERVAL ? DAY)', [$today, $warning]);
            } elseif ($request->aging_level === 'Warning') {
                $query->whereRaw('DATE(created_on) < DATE_SUB(?, INTERVAL ? DAY)', [$today, $warning])
                      ->whereRaw('DATE(created_on) >= DATE_SUB(?, INTERVAL ? DAY)', [$today, $critical]);
            } elseif ($request->aging_level === 'Critical') {
                $query->whereRaw('DATE(created_on) < DATE_SUB(?, INTERVAL ? DAY)', [$today, $critical])
                      ->whereRaw('DATE(created_on) >= DATE_SUB(?, INTERVAL ? DAY)', [$today, $overdue]);
            } elseif ($request->aging_level === 'Overdue') {
                $query->whereRaw('DATE(created_on) < DATE_SUB(?, INTERVAL ? DAY)', [$today, $overdue]);
            }
        }

        if ($request->pa_status) {
            $query->where('pa_constraint', 'like', "%{$request->pa_status}%");
        }

        // Filter RFS Terlewat atau Aktivasi Terlewat (Overdue)
        if ($request->rfs_status === 'terlewat') {
            $query->whereNotNull('target_rfs')
                  ->where('target_rfs', '<', $today)
                  ->where('status', '!=', 'Selesai');
        } elseif ($request->rfs_status === 'overdue') {
            $query->whereNotNull('target_activation')
                  ->where('target_activation', '<', $today)
                  ->where('status', '!=', 'Selesai');
        }

        // Filter overdue: target_activation < today and status != Selesai
        if ($request->filter === 'overdue') {
            $query->where('target_activation', '<', $today)
                  ->where('status', '!=', 'Selesai');
        }

        $perPage = max(5, min(500, (int) ($request->per_page ?? 20)));
        $projects = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        // Get unique region names for filter dropdown
        $picSubBidangs = \App\Models\Region::orderBy('name')->pluck('name');

        // Get unique pa_constraint for filter dropdown
        $paConstraints = Project::whereNotNull('pa_constraint')
            ->where('pa_constraint', '!=', '')
            ->distinct()
            ->orderBy('pa_constraint')
            ->pluck('pa_constraint');

        return view('projects.index', compact('projects', 'picSubBidangs', 'paConstraints'));
    }

    public function bulkDelete(Request $request)
    {
        if (Gate::denies('bulkDelete', Project::class)) {
            abort(403, 'Unauthorized');
        }

        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada proyek yang dipilih']);
        }

        try {
            $projects = Project::whereIn('id', $ids)->get();
            $count = $projects->count();
            $projectNumbers = $projects->pluck('project_number')->take(10)->implode(', ');

            \App\Services\Activity::log("Bulk delete {$count} proyek: {$projectNumbers}" . ($count > 10 ? '...' : ''), 'projects');

            Project::whereIn('id', $ids)->delete();
            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$count} proyek"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus proyek: ' . $e->getMessage()
            ]);
        }
    }

    public function deleteAll(Request $request)
    {
        if (Gate::denies('bulkDelete', Project::class)) {
            abort(403, 'Unauthorized');
        }

        try {
            $query = Project::withAging();

            if ($request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('project_number', 'like', "%{$request->search}%")
                      ->orWhere('customer_name', 'like', "%{$request->search}%")
                      ->orWhere('product_name', 'like', "%{$request->search}%")
                      ->orWhereHas('ptl', function($q) use ($request) {
                          $q->where('name', 'like', "%{$request->search}%");
                      })
                      ->orWhere('ptl_disposition', 'like', "%{$request->search}%")
                      ->orWhere('address', 'like', "%{$request->search}%");
                });
            }

            if ($request->wilayah) {
                $query->whereHas('region', function($q) use ($request) {
                    $q->where('name', $request->wilayah);
                });
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($request->aging_level) {
                $settings = \App\Helpers\AgingHelper::getSettings();
                $warning = $settings->warning_days;
                $critical = $settings->critical_days;
                $overdue = $settings->overdue_days;

                if ($request->aging_level === 'On Track') {
                    $query->where('created_on', '>=', now()->subDays($warning)->startOfDay());
                } elseif ($request->aging_level === 'Warning') {
                    $query->where('created_on', '<', now()->subDays($warning)->startOfDay())
                          ->where('created_on', '>=', now()->subDays($critical)->startOfDay());
                } elseif ($request->aging_level === 'Critical') {
                    $query->where('created_on', '<', now()->subDays($critical)->startOfDay())
                          ->where('created_on', '>=', now()->subDays($overdue)->startOfDay());
                } elseif ($request->aging_level === 'Overdue') {
                    $query->where('created_on', '<', now()->subDays($overdue)->startOfDay());
                }
            }

            if ($request->pa_status) {
                $query->where('pa_constraint', 'like', "%{$request->pa_status}%");
            }

            $today = now()->timezone('Asia/Jakarta')->toDateString();

            if ($request->rfs_status === 'terlewat') {
                $query->whereNotNull('target_rfs')
                      ->where('target_rfs', '<', $today)
                      ->where('status', '!=', 'Selesai');
            } elseif ($request->rfs_status === 'overdue') {
                $query->whereNotNull('target_activation')
                      ->where('target_activation', '<', $today)
                      ->where('status', '!=', 'Selesai');
            }

            if ($request->filter === 'overdue') {
                $query->where('target_activation', '<', $today)
                      ->where('status', '!=', 'Selesai');
            }

            $count = $query->count();

            if ($count === 0) {
                return response()->json(['success' => false, 'message' => 'Tidak ada proyek untuk dihapus']);
            }

            $backupFilename = null;
            if ($request->input('backup') !== '0') {
                // Fetch projects to perform the automatic backup
                $projectsToBackup = $query->get();
                $backupFilename = \App\Services\ProjectBackupService::backupProjects($projectsToBackup, 'delete_all');
                Project::whereIn('id', $projectsToBackup->pluck('id'))->delete();
            } else {
                $query->delete();
            }

            $filters = json_encode($request->only(['search', 'wilayah', 'status', 'aging_level', 'pa_status', 'filter', 'rfs_status']));
            \App\Services\Activity::log("Delete all {$count} proyek dengan filter: {$filters}", 'projects');

            $msg = "Berhasil menghapus {$count} proyek.";
            if ($backupFilename) {
                $msg .= " Backup otomatis disimpan dan diunduh.";
            }

            if ($request->ajax() || $request->wantsJson()) {
                $payload = [
                    'success' => true,
                    'message' => $msg
                ];
                if ($backupFilename) {
                    $payload['download_url'] = route('project-backup.download', ['filename' => $backupFilename]);
                }
                return response()->json($payload);
            }

            $redirect = redirect()->back()->with('success', $msg);
            if ($backupFilename) {
                $redirect = $redirect->with('download_backup', $backupFilename);
            }
            return $redirect;
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus proyek: ' . $e->getMessage()
                ]);
            }

            return redirect()->back()->with('error', 'Gagal menghapus proyek: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $picSubBidangs = \App\Models\Region::orderBy('name')->pluck('name');
        $ptlUsers = \App\Models\User::where('role', 'PTL')->orderBy('name')->get();
        $regions = \App\Models\Region::orderBy('name')->get();

        return view('projects.create', compact('picSubBidangs', 'ptlUsers', 'regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_number' => 'required|string|max:30|unique:projects',
            'customer_name' => 'required|string|max:100',
            'product_name' => 'nullable|string|max:70',
            'address' => 'nullable|string',
            'mutation_type' => 'nullable|string|max:25',
            'target_activation' => 'nullable|date',
            'pa_status' => 'nullable|in:AKTIVASI,READY TO BILL,PA CANCEL',
            'ptl_id' => 'nullable|exists:users,id',
            'region_id' => 'nullable|exists:regions,id',
            'ptl_disposition' => 'nullable|string',
            'ptl_confirmation' => 'nullable|string|max:100',
            'pa_constraint' => 'nullable|string',
            'target_rfs' => 'nullable|date',
            'created_date' => 'nullable|date',
            'aging' => 'nullable|integer',
            'notes' => 'nullable|string',
            'target_date' => 'nullable|date',
            'status' => 'required|in:On Progress,Terkendala,Selesai',
        ]);

        $validated['created_by'] = auth()->id();

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil ditambahkan');
    }

    public function show(Project $project)
    {
        if (Gate::denies('view', $project)) {
            return redirect()->route(
                auth()->user()->isManager() ? 'executive.projects.index' : 'projects.index'
            )->with('error', 'Anda tidak memiliki akses ke proyek ini.');
        }
        return view('projects.show', compact('project'));
    }

    public function detail(Project $project)
    {
        if (Gate::denies('view', $project)) {
            return response()->json(['error' => 'Anda tidak memiliki akses ke proyek ini.'], 403);
        }
        $project->load(['noteWeeklies' => function ($q) {
            $q->with('user:id,name,role')->orderByDesc('created_at')->limit(10);
        }]);
        return view('projects.detail-partial', compact('project'));
    }

    public function edit(Project $project)
    {
        if (auth()->user()->role === 'PTL' || auth()->user()->role === 'Manager') {
            abort(403, 'Akses ditolak. PTL hanya boleh menggunakan fitur Update Progress.');
        }

        $picSubBidangs = \App\Models\Region::orderBy('name')->pluck('name');
        $ptlUsers = \App\Models\User::where('role', 'PTL')->orderBy('name')->get();

        return view('projects.edit', compact('project', 'picSubBidangs', 'ptlUsers'));
    }

    public function update(Request $request, Project $project)
    {
        if (Gate::denies('update', $project) || auth()->user()->role === 'PTL') {
            abort(403, 'Unauthorized. PTL must use updateProgress endpoint.');
        }

        $validated = $request->validate([
            'project_number' => 'required|string|max:30|unique:projects,project_number,' . $project->id,
            'customer_name' => 'required|string|max:100',
            'product_name' => 'nullable|string|max:70',
            'address' => 'nullable|string',
            'mutation_type' => 'nullable|string|max:25',
            'target_activation' => 'nullable|date',
            'pa_status' => 'nullable|in:AKTIVASI,READY TO BILL,PA CANCEL',
            'ptl_id' => 'nullable|exists:users,id',
            'region_id' => 'nullable|exists:regions,id',
            'ptl_disposition' => 'nullable|string',
            'ptl_confirmation' => 'nullable|string|max:100',
            'pa_constraint' => 'nullable|string',
            'target_rfs' => 'nullable|date',
            'created_date' => 'nullable|date',
            'aging' => 'nullable|integer',
            'notes' => 'nullable|string',
            'target_date' => 'nullable|date',
            'status' => 'required|in:On Progress,Terkendala,Selesai',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'Selesai' && $project->status !== 'Selesai') {
            // Logika penyelesaian (jika ada tambahan di masa depan)
        }

        $project->update(array_merge($validated, ['updated_by' => auth()->id()]));

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil diupdate');
    }

    public function updateStatus(Request $request, Project $project)
    {
        if (Gate::denies('update', $project)) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'status' => 'required|in:On Progress,Terkendala,Selesai',
            'notes' => 'nullable',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'Selesai' && $project->status !== 'Selesai') {
            // Logika penyelesaian (jika ada tambahan di masa depan)
        }

        $project->update(array_merge($validated, ['updated_by' => auth()->id()]));

        return redirect()->route('projects.show', $project)->with('success', 'Status proyek berhasil diupdate');
    }

    /**
     * PTL-specific progress update endpoint.
     * Uses UpdateProgressRequest for validation (pa_constraint required).
     * Sets updated_by for audit trail + activity log.
     */
    public function updateProgress(UpdateProgressRequest $request, Project $project)
    {
        $validated = $request->validated();
        $validated['updated_by'] = auth()->id();

        // Rekam perubahan field sebelum update untuk audit trail
        $fieldLabels = [
            'pa_constraint'    => 'Kendala PA',
            'target_rfs'       => 'Target RFS',
            'ptl_confirmation' => 'Konfirmasi PTL',
            'ptl_disposition'  => 'Disposisi PTL',
            'status'           => 'Status',
        ];

        $changes = [];
        foreach ($fieldLabels as $field => $label) {
            if (array_key_exists($field, $validated)) {
                $oldVal = $project->$field ?? '(kosong)';
                $newVal = $validated[$field] ?? '(kosong)';
                if ((string) $oldVal !== (string) $newVal) {
                    $changes[] = "{$label}: [{$oldVal}] → [{$newVal}]";
                }
            }
        }

        $project->update($validated);

        // Catat ke activity_logs
        $changeDesc = !empty($changes)
            ? implode(' | ', $changes)
            : 'Tidak ada perubahan nilai';

        \App\Services\Activity::log(
            "PTL update progress proyek #{$project->project_number} ({$project->customer_name}): {$changeDesc}",
            'projects'
        );

        return redirect()->route('projects.show', $project)->with('success', 'Progress proyek berhasil diperbarui.');
    }

    /**
     * Show the progress form for PTL.
     */
    public function progressForm(Project $project)
    {
        if (Gate::denies('update', $project)) {
            return redirect()->route('projects.index')->with('error', 'Anda tidak memiliki akses ke proyek ini.');
        }

        return view('projects.progress', compact('project'));
    }

    public function destroy(Project $project)
    {
        if (Gate::denies('delete', $project)) {
            abort(403, 'Unauthorized');
        }

        $project->delete();
    }

    /**
     * Download backup file from local storage.
     */
    public function downloadBackup($filename)
    {
        // Simple security check: prevent directory traversal by validating filename pattern
        if (!preg_match('/^backup_projects_[a-zA-Z0-9_]+\.xlsx$/', $filename)) {
            abort(404, 'Invalid backup filename format.');
        }

        $path = 'backups/' . $filename;

        if (!\Illuminate\Support\Facades\Storage::exists($path)) {
            abort(404, 'Backup file not found.');
        }

        return \Illuminate\Support\Facades\Storage::download($path, $filename);
    }
}
