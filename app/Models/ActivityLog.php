<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function causer(): MorphTo
    {
        return $this->morphTo();
    }

    public static function log(string $description, ?string $logName = null, ?array $properties = null): static
    {
        return static::create([
            'log_name' => $logName ?? 'default',
            'description' => $description,
            'properties' => $properties,
        ]);
    }

    public static function causedBy($user): static
    {
        if ($user) {
            static::withoutEvents(function () use ($user) {
                auth()->setUser($user);
            });
        }
        return new static;
    }

    public function inLog(string $logName): static
    {
        $this->logName = $logName;
        return $this;
    }
}