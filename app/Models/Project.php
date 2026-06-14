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
        'ptl_id',
        'region_id',
        'ptl_disposition',
        'ptl_confirmation',
        'pa_constraint',
        'target_rfs',
        'created_date',
        'created_on',
        'notes',
        'target_date',
        'status',
        'last_notified_level',
        'created_by',
        'updated_by',
        'completion_date',
        'installation_status',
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
            'sla_status',
            'ptl_name',
            'pic_sub_bidang',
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

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function ptl(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ptl_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function noteWeeklies(): HasMany
    {
        return $this->hasMany(NoteWeekly::class);
    }

    /**
     * Get the latest note for this project (for reporting)
     */
    public function latestNote()
    {
        return $this->hasOne(NoteWeekly::class)->latestOfMany();
    }

    /**
     * Scope to dynamically calculate aging_days using database engine
     */
    public function scopeWithAging($query)
    {
        $currentDate = now()->timezone('Asia/Jakarta')->toDateString();
        $query->addSelect([
            '*',
            \Illuminate\Support\Facades\DB::raw("DATEDIFF('{$currentDate}', DATE(created_on)) as aging_days")
        ]);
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

    $createdDate = \Carbon\Carbon::parse($this->created_on)->format('Y-m-d');
    $todayDate = now()->timezone('Asia/Jakarta')->format('Y-m-d');

    return (int) \Carbon\Carbon::parse($createdDate)->diffInDays(\Carbon\Carbon::parse($todayDate));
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

    $targetDateStr = \Carbon\Carbon::parse($this->target_activation)->format('Y-m-d');
    $todayDateStr = now()->timezone('Asia/Jakarta')->format('Y-m-d');

    $targetDate = \Carbon\Carbon::parse($targetDateStr);
    $todayDate = \Carbon\Carbon::parse($todayDateStr);

    if ($todayDate->lte($targetDate)) {
        return 0;
    }

    return (int) $targetDate->diffInDays($todayDate);
}

/**
 * Days remaining until target activation (positive = future, negative = overdue)
 */
public function getDaysToTargetAttribute(): int
{
    if (empty($this->target_activation)) {
        return 0;
    }

    $targetDateStr = \Carbon\Carbon::parse($this->target_activation)->format('Y-m-d');
    $todayDateStr = now()->timezone('Asia/Jakarta')->format('Y-m-d');

    return (int) (\Carbon\Carbon::parse($targetDateStr)->diffInDays(\Carbon\Carbon::parse($todayDateStr), false) * -1);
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

/**
 * Accessor for ptl_name (relational)
 */
public function getPtlNameAttribute(): ?string
{
    return $this->ptl?->name;
}

/**
 * Accessor for pic_sub_bidang (relational)
 */
public function getPicSubBidangAttribute(): ?string
{
    return $this->region?->name;
}

    // =========================================================================
    // ELOQUENT EVENT HOOKS (TRIGGERS & AUTOMATION)
    // Penjelasan Lengkap: cheatsheet_sidang.md -> Section 10 (Auto-Dismiss) & Section 3
    // =========================================================================
    public static function boot(): void
    {
        parent::boot();

        // CTRL + / : Event 'saving' dipicu tepat sebelum data ditulis ke database (Insert/Update)
        static::saving(function (Project $project) {
            // CTRL + / : Transisi Status -> Selesai. Set tanggal penyelesaian secara otomatis.
            if ($project->isDirty('status') && $project->status === 'Selesai') {
                $project->completion_date = now()->toDateString();
                return;
            }

            // CTRL + / : Transisi Status -> Dari Selesai diubah kembali. Hapus tanggal penyelesaian.
            if ($project->isDirty('status') && $project->getOriginal('status') === 'Selesai') {
                $project->completion_date = null;
            }
        });

        // CTRL + / : Event 'saved' dipicu setelah data berhasil disimpan ke database
        static::saved(function (Project $project) {
            // AUTO-DISMISS NOTIFIKASI:
            // Menghapus seluruh data alert warning/eskalasi yang terkait dengan proyek ini sesaat setelah data diperbarui.
            try {
                \Illuminate\Support\Facades\DB::table('notifications')
                    ->where(function ($query) use ($project) {
                        $query->whereJsonContains('data->project_id', $project->id)
                              ->orWhereJsonContains('data->project_id', (string) $project->id)
                              ->orWhere('data', 'like', '%"project_id":' . $project->id . '%')
                              ->orWhere('data', 'like', '%"project_id":"' . $project->id . '"%');
                    })
                    ->delete();
            } catch (\Exception $e) {
                // CTRL + / : Fallback jika database tidak mendukung JSON contains (SQLite/Engine compatibility)
                try {
                    \Illuminate\Support\Facades\DB::table('notifications')
                        ->where('data', 'like', '%"project_id":' . $project->id . '%')
                        ->orWhere('data', 'like', '%"project_id":"' . $project->id . '"%')
                        ->delete();
                } catch (\Exception $ex) {
                    // Fail-safe
                }
            }
        });
    }
}
