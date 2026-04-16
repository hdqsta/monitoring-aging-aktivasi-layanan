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
        'created_by',
    ];

    protected $casts = [
        'target_date' => 'date',
        'target_activation' => 'date',
        'target_rfs' => 'date',
        'created_date' => 'date',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function constraints(): HasMany
    {
        return $this->hasMany(ProjectConstraint::class);
    }

    public function calculateAging(): void
    {
        if ($this->status === 'Selesai') {
            $this->aging_days = 0;
            $this->aging_level = 'On Track';
            return;
        }

        $targetDate = \Carbon\Carbon::parse($this->target_date);
        $today = \Carbon\Carbon::today();

        if ($today->gt($targetDate)) {
            $this->aging_days = $targetDate->diffInDays($today);
        } else {
            $this->aging_days = 0;
        }

        $this->updateAgingLevel();
    }

    public function updateAgingLevel(): void
    {
        $settings = AgingSetting::first() ?? new AgingSetting([
            'warning_days' => 1,
            'critical_days' => 8,
            'overdue_days' => 15,
        ]);

        $days = $this->aging_days;

        if ($days == 0) {
            $this->aging_level = 'On Track';
        } elseif ($days <= $settings->warning_days) {
            $this->aging_level = 'Warning';
        } elseif ($days <= $settings->critical_days) {
            $this->aging_level = 'Critical';
        } else {
            $this->aging_level = 'Overdue';
        }
    }

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Project $project) {
            $project->calculateAging();
        });
    }
}
