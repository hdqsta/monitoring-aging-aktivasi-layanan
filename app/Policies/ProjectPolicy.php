<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Staff Aktivasi', 'PTL']);
    }

    public function view(User $user, Project $project): bool
    {
        if (in_array($user->role, ['Admin', 'Staff Aktivasi'])) {
            return true;
        }

        if ($user->isPTL()) {
            return $project->ptl_name === $user->ptl_name;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Project $project): bool
    {
        if (in_array($user->role, ['Admin', 'Staff Aktivasi'])) {
            return true;
        }

        if ($user->isPTL()) {
            return $project->ptl_name === $user->ptl_name;
        }

        return false;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin();
    }

    public function bulkDelete(User $user): bool
    {
        return $user->isAdmin();
    }
}