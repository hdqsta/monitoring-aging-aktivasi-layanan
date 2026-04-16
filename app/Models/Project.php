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

        protected $appends = [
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function constraints(): HasMany
    {
        return $this->hasMany(ProjectConstraint::class);
    }

//    public function calculateAging(): void
//     {
//         // 1. Prioritaskan Selesai
//         if ($this->status === 'Selesai') {
//             $this->aging_days = 0;
//             $this->aging_level = 'On Track';
//             return;
//         }

//         // 2. Ambil angka absolut dari kolom Aging di Excel
//         $this->aging_days = !is_null($this->aging) ? (int) $this->aging : 0;

//         $this->updateAgingLevel();
//     }

    // public function updateAgingLevel(): void
    // {
    //     // 3. Paksa threshold sesuai standar Excel Anda (Warning: 7, Critical: 14)
    //     $settings = AgingSetting::first() ?? new AgingSetting([
    //         'warning_days' => 7,
    //         'critical_days' => 14,
    //         'overdue_days' => 15,
    //     ]);

    //     $days = (int) $this->aging_days;

    //     if ($days <= 0) {
    //         $this->aging_level = 'On Track';
    //     } elseif ($days <= $settings->warning_days) {
    //         $this->aging_level = 'Warning';
    //     } elseif ($days <= $settings->critical_days) {
    //         $this->aging_level = 'Critical';
    //     } else {
    //         $this->aging_level = 'Overdue';
    //     }
    // }



    // Fitur 1: Menghitung jumlah hari keterlambatan dari target
    public function getOverdueDaysAttribute(): int
    {
        if ($this->status === 'Selesai' || empty($this->target_date)) {
            return 0;
        }

        $targetDate = \Carbon\Carbon::parse($this->target_date)->startOfDay();
        $today = \Carbon\Carbon::today();

        return $today->gt($targetDate) ? $targetDate->diffInDays($today) : 0;
    }

    // Fitur 2: Menghitung sisa hari menuju batas target aktivasi
    public function getDaysToTargetAttribute(): int
    {
        if ($this->status === 'Selesai' || empty($this->target_date)) {
            return 0;
        }

        $targetDate = \Carbon\Carbon::parse($this->target_date)->startOfDay();
        $today = \Carbon\Carbon::today();

        return $targetDate->gt($today) ? $today->diffInDays($targetDate) : 0;
    }

    // Status gabungan real-time untuk dasbor
    public function getSlaStatusAttribute(): string
    {
        if ($this->status === 'Selesai') {
            return 'Selesai';
        }

        if ($this->overdue_days > 0) {
            return 'Overdue';
        }

        // Anda dapat mengatur limit ambang batas di sini
        if ($this->days_to_target <= 3) {
            return 'Critical';
        }

        if ($this->days_to_target <= 7) {
            return 'Warning';
        }

        return 'On Track';
    }

    public static function boot(): void
    {
        parent::boot();

        // static::saving(function (Project $project) {
        //     $project->calculateAging();
        // });
    }
}
