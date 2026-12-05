<?php

namespace App\Observers;

use App\Models\Project;
use App\Services\Activity;

class ProjectObserver
{
    public function created(Project $project): void
    {
        Activity::inLog('projects')
            ->performedOn($project)
            ->causedBy($project->creator)
            ->record("Membuat proyek: {$project->project_number} - {$project->customer_name}");
    }

    public function updating(Project $project): void
    {
        // Track who made the modification for audit trail
        if (auth()->check()) {
            $project->updated_by = auth()->id();
        }
    }

    public function updated(Project $project): void
    {
        // Reset last_notified_level when aging base date is revised
        if ($project->wasChanged('created_on') && $project->last_notified_level !== null) {
            Project::withoutEvents(function () use ($project) {
                $project->updateQuietly(['last_notified_level' => null]);
            });
        }

        $changes = $project->getChanges();

        $logMessage = "Update proyek: {$project->project_number}";

        $relevantFields = ['status', 'pa_constraint', 'ptl_name', 'ptl_disposition', 'ptl_confirmation', 'pa_status', 'notes'];

        $changedFields = array_intersect_key($changes, array_flip($relevantFields));

        if (!empty($changedFields)) {
            $details = [];
            foreach ($changedFields as $field => $value) {
                if ($field === 'status') {
                    $details[] = "status: {$project->getOriginal('status')} → {$value}";
                } elseif ($field === 'pa_constraint') {
                    $details[] = "kendala PA: {$project->getOriginal('pa_constraint')} → {$value}";
                } else {
                    $details[] = "{$field}: {$project->getOriginal($field)} → {$value}";
                }
            }
            $logMessage .= " [" . implode(', ', $details) . "]";
        }

        Activity::inLog('projects')
            ->performedOn($project)
            ->record($logMessage);
    }

    public function deleted(Project $project): void
    {
        Activity::inLog('projects')
            ->performedOn($project)
            ->record("Hapus proyek: {$project->project_number} - {$project->customer_name}");
    }
}