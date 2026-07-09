<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

// =========================================================================
// OTORISASI GEOFENCING (POLICIES)
// Dokumen Panduan:  -> Section 4 (Geofencing Otorisasi)
// =========================================================================
class ProjectPolicy
{
    /**
     * Menentukan apakah user dapat melihat daftar proyek secara umum.
     * Admin, Officer, PTL, dan Manager memiliki hak melihat dashboard / list.
     */
    public function viewAny(User $user): bool
    {
        // CTRL + / : Memvalidasi apakah user memiliki salah satu role valid
        return in_array($user->role, ['Admin', 'Officer', 'PTL', 'Manager']);
    }

    /**
     * PROSES GEOFENCING DATA (ISOLASI HAK AKSES BACA):
     * - Admin, Officer, & Manager: Dapat melihat seluruh data proyek tanpa batasan regional.
     * - PTL: Dibatasi ketat hanya dapat melihat data proyek yang region_id nya cocok dengan region_id user.
     */
    public function view(User $user, Project $project): bool
    {
        // CTRL + / : Bypass batasan wilayah untuk Admin, Officer, dan Manager
        if (in_array($user->role, ['Admin', 'Officer', 'Manager'])) {
            return true;
        }

        // CTRL + / : Terapkan Geofencing untuk role PTL. User harus menjadi PTL proyek tersebut.
        if ($user->isPTL()) {
            return $project->ptl_id === $user->id || 
                   ($project->ptl_disposition && strtolower(trim($project->ptl_disposition)) === strtolower(trim($user->name)));
        }

        return false;
    }

    /**
     * Penentu hak pembuatan data baru. Hanya Admin yang dapat memicu create form secara manual.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * PROSES GEOFENCING DATA (ISOLASI HAK AKSES EDIT):
     * - Admin & Officer: Hak akses penuh untuk melakukan update data proyek secara global.
     * - PTL: Dibatasi ketat, hanya dapat mengupdate progress proyek milik wilayahnya sendiri (region_id cocok).
     * - Manager: Dilarang mengedit data (Read-Only) demi menjaga objektivitas laporan.
     */
    public function update(User $user, Project $project): bool
    {
        // CTRL + / : Berikan akses edit global ke Admin dan Officer
        if (in_array($user->role, ['Admin', 'Officer'])) {
            return true;
        }

        // CTRL + / : Terapkan Geofencing edit. PTL hanya bisa mengedit proyek yang ditugaskan ke PTL ini.
        if ($user->isPTL()) {
            return $project->ptl_id === $user->id || 
                   ($project->ptl_disposition && strtolower(trim($project->ptl_disposition)) === strtolower(trim($user->name)));
        }

        return false;
    }

    /**
     * Proteksi penghapusan data tunggal. Hanya diperuntukkan untuk level Admin.
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }

    /**
     * Proteksi penghapusan massal (Bulk Delete). Hanya diizinkan untuk level Admin.
     */
    public function bulkDelete(User $user): bool
    {
        return $user->isAdmin();
    }
}