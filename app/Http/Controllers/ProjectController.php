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
        $query = Project::query();

        // Filter untuk PTL - hanya lihat proyek di KPNODE yang sama
        if (auth()->user()->isPTL() && auth()->user()->kpnode) {
            $query->where('pic_sub_bidang', auth()->user()->kpnode)
          ->where('ptl_name', auth()->user()->name);
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('project_number', 'like', "%{$request->search}%")
                  ->orWhere('customer_name', 'like', "%{$request->search}%")
                  ->orWhere('product_name', 'like', "%{$request->search}%")
                  ->orWhere('ptl_name', 'like', "%{$request->search}%")
                  ->orWhere('address', 'like', "%{$request->search}%");
            });
        }

        // Filter by pic_sub_bidang (kolom langsung)
        if ($request->wilayah) {
            $query->where('pic_sub_bidang', $request->wilayah);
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
                $query->where('aging_days', '<=', $warning);
            } elseif ($request->aging_level === 'Warning') {
                $query->whereBetween('aging_days', [$warning + 1, $critical]);
            } elseif ($request->aging_level === 'Critical') {
                $query->whereBetween('aging_days', [$critical + 1, $overdue]);
            } elseif ($request->aging_level === 'Overdue') {
                $query->where('aging_days', '>', $overdue);
            }
        }

        if ($request->pa_status) {
            $query->where('pa_constraint', 'like', "%{$request->pa_status}%");
        }

        // Filter overdue: target_activation < today and status != Selesai
        if ($request->filter === 'overdue') {
            $query->where('target_activation', '<', now()->toDateString())
                  ->where('status', '!=', 'Selesai');
        }

        $projects = $query->orderByDesc('created_at')->paginate(20);

        // Get unique pic_sub_bidang for filter dropdown
        $picSubBidangs = Project::whereNotNull('pic_sub_bidang')
            ->where('pic_sub_bidang', '!=', '')
            ->distinct()
            ->orderBy('pic_sub_bidang')
            ->pluck('pic_sub_bidang');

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
            $query = Project::query();

            if ($request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('project_number', 'like', "%{$request->search}%")
                      ->orWhere('customer_name', 'like', "%{$request->search}%")
                      ->orWhere('product_name', 'like', "%{$request->search}%")
                      ->orWhere('ptl_name', 'like', "%{$request->search}%")
                      ->orWhere('address', 'like', "%{$request->search}%");
                });
            }

            if ($request->wilayah) {
                $query->where('pic_sub_bidang', $request->wilayah);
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
                    $query->where('aging_days', '<=', $warning);
                } elseif ($request->aging_level === 'Warning') {
                    $query->whereBetween('aging_days', [$warning + 1, $critical]);
                } elseif ($request->aging_level === 'Critical') {
                    $query->whereBetween('aging_days', [$critical + 1, $overdue]);
                } elseif ($request->aging_level === 'Overdue') {
                    $query->where('aging_days', '>', $overdue);
                }
            }

            if ($request->pa_status) {
                $query->where('pa_constraint', 'like', "%{$request->pa_status}%");
            }

            if ($request->filter === 'overdue') {
                $query->where('target_activation', '<', now()->toDateString())
                      ->where('status', '!=', 'Selesai');
            }

            $count = $query->count();

            if ($count === 0) {
                return response()->json(['success' => false, 'message' => 'Tidak ada proyek untuk dihapus']);
            }

            $filters = json_encode($request->only(['search', 'wilayah', 'status', 'aging_level', 'pa_status', 'filter']));
            \App\Services\Activity::log("Delete all {$count} proyek dengan filter: {$filters}", 'projects');

            $query->delete();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Berhasil menghapus {$count} proyek"
                ]);
            }

            return redirect()->back()->with('success', "Berhasil menghapus {$count} proyek");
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
        $picSubBidangs = Project::whereNotNull('pic_sub_bidang')
            ->where('pic_sub_bidang', '!=', '')
            ->distinct()
            ->orderBy('pic_sub_bidang')
            ->pluck('pic_sub_bidang');

        return view('projects.create', compact('picSubBidangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_number' => 'required|unique:projects',
            'customer_name' => 'required',
            'product_name' => 'nullable',
            'address' => 'nullable',
            'mutation_type' => 'nullable',
            'target_activation' => 'nullable|date',
            'pa_status' => 'nullable',
            'ptl_name' => 'nullable',
            'pic_sub_bidang' => 'nullable',
            'ptl_disposition' => 'nullable',
            'ptl_confirmation' => 'nullable',
            'pa_constraint' => 'nullable',
            'target_rfs' => 'nullable|date',
            'created_date' => 'nullable|date',
            'aging' => 'nullable|integer',
            'notes' => 'nullable',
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
        return view('projects.detail-partial', compact('project'));
    }

    public function edit(Project $project)
    {
        $picSubBidangs = Project::whereNotNull('pic_sub_bidang')
            ->where('pic_sub_bidang', '!=', '')
            ->distinct()
            ->orderBy('pic_sub_bidang')
            ->pluck('pic_sub_bidang');

        return view('projects.edit', compact('project', 'picSubBidangs'));
    }

    public function update(Request $request, Project $project)
    {
        if (Gate::denies('update', $project)) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'project_number' => 'required|unique:projects,project_number,' . $project->id,
            'customer_name' => 'required',
            'product_name' => 'nullable',
            'address' => 'nullable',
            'mutation_type' => 'nullable',
            'target_activation' => 'nullable|date',
            'pa_status' => 'nullable',
            'ptl_name' => 'nullable',
            'pic_sub_bidang' => 'nullable',
            'ptl_disposition' => 'nullable',
            'ptl_confirmation' => 'nullable',
            'pa_constraint' => 'nullable',
            'target_rfs' => 'nullable|date',
            'created_date' => 'nullable|date',
            'aging' => 'nullable|integer',
            'notes' => 'nullable',
            'target_date' => 'nullable|date',
            'status' => 'required|in:On Progress,Terkendala,Selesai',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'Selesai' && $project->status !== 'Selesai') {
            $unresolved = $project->constraints()->where('is_resolved', false)->count();
            if ($unresolved > 0) {
                return redirect()->back()->with('error', "Ada {$unresolved} kendala belum resolved")->withInput();
            }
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
            $unresolved = $project->constraints()->where('is_resolved', false)->count();
            if ($unresolved > 0) {
                return redirect()->back()->with('error', "Ada {$unresolved} kendala belum resolved")->withInput();
            }
        }

        $project->update(array_merge($validated, ['updated_by' => auth()->id()]));

        return redirect()->route('projects.show', $project)->with('success', 'Status proyek berhasil diupdate');
    }

    /**
     * PTL-specific progress update endpoint.
     * Uses UpdateProgressRequest for validation (pa_constraint required).
     * Sets updated_by for audit trail.
     */
    public function updateProgress(UpdateProgressRequest $request, Project $project)
    {
        $validated = $request->validated();
        $validated['updated_by'] = auth()->id();

        $project->update($validated);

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
        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus');
    }

    public function resetAllAgingLevels()
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Unauthorized');
        }

        // Reset last_notified_level for all projects
        Project::query()->update(['last_notified_level' => null]);

        return redirect()->back()->with('success', 'Berhasil mereset seluruh status notifikasi proyek. Sistem akan mengirim ulang notifikasi pada update berikutnya.');
    }
}
