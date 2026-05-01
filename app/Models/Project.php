<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_number',
        'customer_name',
        'product_name',
        'address',
        'mutation_type',
        'target_activation',
        'pa_status',
        'ptl_name',
        'pic_sub_bidang',
        'ptl_disposition',
        'ptl_confirmation',
        'pa_constraint',
        'target_rfs',
        'created_date',
        'created_on',
        'aging',
        'notes',
        'target_date',
        'status',
        'aging_days',
        'aging_level',
        'last_notified_level',
        'created_by',
        'updated_by',
        'completion_date',
    ];

    protected $casts = [
        'target_date' => 'date',
        'target_activation' => 'date',
        'target_rfs' => 'date',
        'created_date' => 'date',
        'created_on' => 'datetime',
        'completion_date' => 'date',
    ];

        protected $appends = [
            'aging_days',
            'aging_level',
            'overdue_days',
            'days_to_target',
            'sla_status'
        ];

    /**
     * Accessor for target_activation to handle both string and Carbon
     */
    public function getTargetActivationAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
        if ($value instanceof \Carbon\Carbon) {
            return $value;
        }
        return \Carbon\Carbon::parse($value);
    }

    /**
     * Accessor for target_rfs to handle both string and Carbon
     */
    public function getTargetRfsAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
        if ($value instanceof \Carbon\Carbon) {
            return $value;
        }
        return \Carbon\Carbon::parse($value);
    }

    /**
     * Accessor for created_date to handle both string and Carbon
     */
    public function getCreatedDateAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
        if ($value instanceof \Carbon\Carbon) {
            return $value;
        }
        return \Carbon\Carbon::parse($value);
    }

    /**
     * Accessor for created_on to handle both string and Carbon
     */
    public function getCreatedOnAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
        if ($value instanceof \Carbon\Carbon) {
            return $value;
        }
        return \Carbon\Carbon::parse($value);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getRegionAttribute(): object
    {
        return (object) [
            'name' => ucwords(strtolower($this->pic_sub_bidang ?? 'Unknown')),
        ];
    }

    public function constraints(): HasMany
    {
        return $this->hasMany(ProjectConstraint::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function noteWeeklies(): HasMany
    {
        return $this->hasMany(NoteWeekly::class);
    }

/**
 * Calculate aging days from created_on to today (project age in system)
 */
public function getAgingDaysAttribute(): int
{
    if (empty($this->created_on)) {
        return 0;
    }

    if ($this->status === 'Selesai') {
        return 0;
    }

    $createdOn = \Carbon\Carbon::parse($this->created_on)->startOfDay();
    $today = \Carbon\Carbon::today()->startOfDay();

    return $createdOn->diffInDays($today);
}

/**
 * Calculate overdue days: days past target_activation
 * Only counts when today > target_activation
 */
public function getOverdueDaysAttribute(): int
{
    if ($this->status === 'Selesai' || empty($this->target_activation)) {
        return 0;
    }

    $targetDate = \Carbon\Carbon::parse($this->target_activation)->startOfDay();
    $today = \Carbon\Carbon::today()->startOfDay();

    if ($today->lte($targetDate)) {
        return 0;
    }

    return $targetDate->diffInDays($today);
}

/**
 * Days remaining until target activation (positive = future, negative = overdue)
 */
public function getDaysToTargetAttribute(): int
{
    if (empty($this->target_activation)) {
        return 0;
    }

    $targetDate = \Carbon\Carbon::parse($this->target_activation)->startOfDay();
    $today = \Carbon\Carbon::today()->startOfDay();

    return $targetDate->diffInDays($today, false) * -1;
}

/**
 * Determine aging level based on aging_days (project age)
 */
public function getAgingLevelAttribute(): string
{
    if ($this->status === 'Selesai') {
        return 'On Track';
    }

    if (empty($this->created_on)) {
        return 'Unscheduled';
    }

    $settings = \App\Helpers\AgingHelper::getSettings();

    $days = $this->aging_days;

    if ($days <= $settings->warning_days) {
        return 'On Track';
    } elseif ($days <= $settings->critical_days) {
        return 'Warning';
    } elseif ($days <= $settings->overdue_days) {
        return 'Critical';
    } else {
        return 'Overdue';
    }
}

/**
 * SLA status alias for aging_level
 */
public function getSlaStatusAttribute(): string
{
    return $this->aging_level;
}

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Project $project) {
            // Status transition: → Selesai
            if ($project->isDirty('status') && $project->status === 'Selesai') {
                $project->completion_date = now()->toDateString();
                $project->aging_days = 0;
                $project->aging_level = 'On Track';
                return;
            }

            // Status transition: FROM Selesai
            if ($project->isDirty('status') && $project->getOriginal('status') === 'Selesai') {
                $project->completion_date = null;
            }

            $settings = \App\Helpers\AgingHelper::getSettings();

            if (empty($project->created_on)) {
                $project->aging_days = 0;
                $project->aging_level = 'On Track';
                return;
            }

            if ($project->status === 'Selesai') {
                $project->aging_days = 0;
                $project->aging_level = 'On Track';
                return;
            }

            $createdOn = \Carbon\Carbon::parse($project->created_on)->startOfDay();
            $today = \Carbon\Carbon::today()->startOfDay();
            $days = $createdOn->diffInDays($today);

            $project->aging_days = $days;

            if ($days <= $settings->warning_days) {
                $project->aging_level = 'On Track';
            } elseif ($days <= $settings->critical_days) {
                $project->aging_level = 'Warning';
            } elseif ($days <= $settings->overdue_days) {
                $project->aging_level = 'Critical';
            } else {
                $project->aging_level = 'Overdue';
            }
        });
    }
}
