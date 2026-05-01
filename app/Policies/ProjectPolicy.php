<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Any authenticated user with a recognized role can view the list.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Officer', 'PTL', 'Manager']);
    }

    /**
     * Admin & Officer: full visibility.
     * Manager: full visibility (read-only enforced at controller/route level).
     * PTL: only projects matching their KPNODE (pic_sub_bidang).
     */
    public function view(User $user, Project $project): bool
    {
        if (in_array($user->role, ['Admin', 'Officer', 'Manager'])) {
            return true;
        }

        if ($user->isPTL()) {
            return $user->kpnode === $project->pic_sub_bidang;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin: full edit.
     * Officer: full edit (data ingestion scope).
     * PTL: only own KPNODE projects — geographic isolation.
     * Manager: no edit rights.
     */
    public function update(User $user, Project $project): bool
    {
        if (in_array($user->role, ['Admin', 'Officer'])) {
            return true;
        }

        if ($user->isPTL()) {
            return $user->kpnode === $project->pic_sub_bidang;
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