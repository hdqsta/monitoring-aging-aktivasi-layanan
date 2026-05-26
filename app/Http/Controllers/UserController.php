<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Region;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('region')->orderBy('name')->get();
        
        // Identify PTL anomalies (projects outside their assigned kpnode)
        $ptlAnomalies = [];
        $ptlProjects = Project::with('region')
            ->select('ptl_id', 'region_id')
            ->whereNotNull('ptl_id')
            ->distinct()
            ->get()
            ->groupBy('ptl_id');

        foreach ($users as $user) {
            if ($user->isPTL() && $user->region_id) {
                $userProjects = $ptlProjects->get($user->id);
                if ($userProjects) {
                    $otherRegions = $userProjects->filter(function($p) use ($user) {
                        return (int)$p->region_id !== (int)$user->region_id;
                    })->map(function($p) {
                        return $p->region ? $p->region->name : 'Unknown';
                    })->unique()->toArray();
                    
                    if (!empty($otherRegions)) {
                        $ptlAnomalies[$user->id] = $otherRegions;
                    }
                }
            }
        }

        $ptlNames = $this->getPtlNames();
        $regions = Region::orderBy('name')->get();
        $kpnodeOptions = Project::with('region')
            ->whereNotNull('region_id')
            ->select('region_id')
            ->distinct()
            ->get()
            ->map(function ($project) {
                return $project->region ? $project->region->name : null;
            })
            ->filter()
            ->unique()
            ->values()
            ->toArray();
            
        return view('users.index', compact('users', 'ptlNames', 'regions', 'kpnodeOptions', 'ptlAnomalies'));
    }

    /**
     * Get list of unique PTL names from projects for dropdown
     */
    private function getPtlNames()
    {
        return Project::with('region')
            ->whereNotNull('ptl_id')
            ->select('ptl_id', 'region_id')
            ->distinct()
            ->get()
            ->map(function ($project) {
                $ptlName = $project->ptl ? $project->ptl->name : '';
                $regionName = $project->region ? $project->region->name : '';
                return trim($ptlName) . '|' . trim($regionName);
            })
            ->toArray();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:150|unique:users',
            'password' => 'required|string|min:8|max:100',
            'role' => 'required|in:Admin,Officer,PTL,Manager',
            'region_id' => 'nullable|exists:regions,id',
            'ptl_name' => 'nullable|string|max:100',
            'kpnode' => 'nullable|string|max:50',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:150|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|max:100',
            'role' => 'required|in:Admin,Officer,PTL,Manager',
            'region_id' => 'nullable|exists:regions,id',
            'ptl_name' => 'nullable|string|max:100',
            'kpnode' => 'nullable|string|max:50',
        ]);

        if ($validated['password']) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diupdate');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun sendiri');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus');
    }
}
