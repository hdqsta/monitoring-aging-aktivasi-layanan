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
        $ptlNames = $this->getPtlNames();
        $regions = Region::orderBy('name')->get();
        $kpnodeOptions = Project::whereNotNull('pic_sub_bidang')
            ->where('pic_sub_bidang', '!=', '')
            ->distinct()
            ->orderBy('pic_sub_bidang')
            ->pluck('pic_sub_bidang')
            ->toArray();
        return view('users.index', compact('users', 'ptlNames', 'regions', 'kpnodeOptions'));
    }

    /**
     * Get list of unique PTL names from projects for dropdown
     */
    private function getPtlNames()
    {
        return Project::whereNotNull('ptl_name')
            ->where('ptl_name', '!=', '')
            ->distinct()
            ->orderBy('ptl_name')
            ->pluck('ptl_name')
            ->toArray();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:Admin,Officer,PTL,Manager',
            'region_id' => 'nullable|exists:regions,id',
            'ptl_name' => 'nullable|string|max:255',
            'kpnode' => 'nullable|string|max:255',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'role' => 'required|in:Admin,Officer,PTL,Manager',
            'region_id' => 'nullable|exists:regions,id',
            'ptl_name' => 'nullable|string|max:255',
            'kpnode' => 'nullable|string|max:255',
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
