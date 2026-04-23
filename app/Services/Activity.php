<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class Activity
{
    protected ?string $logName = null;
    protected ?object $causer = null;
    protected ?Model $subject = null;

    public static function log(string $description, ?string $logName = null, ?array $properties = null): ActivityLog
    {
        return ActivityLog::create([
            'log_name' => $logName ?? 'default',
            'description' => $description,
            'properties' => $properties,
            'causer_type' => auth()->check() ? auth()->user()->getMorphClass() : null,
            'causer_id' => auth()->check() ? auth()->id() : null,
        ]);
    }

    public static function inLog(string $logName): Activity
    {
        $service = new static;
        $service->logName = $logName;
        return $service;
    }

    public function causedBy($user): self
    {
        $this->causer = $user;
        return $this;
    }

    public function performedOn(Model $subject): self
    {
        $this->subject = $subject;
        return $this;
    }

    public function record(string $description, ?array $properties = null): ActivityLog
    {
        return ActivityLog::create([
            'log_name' => $this->logName ?? 'default',
            'description' => $description,
            'properties' => $properties,
            'subject_type' => $this->subject ? get_class($this->subject) : null,
            'subject_id' => $this->subject?->getKey(),
            'causer_type' => $this->causer ? get_class($this->causer) : (auth()->check() ? auth()->user()->getMorphClass() : null),
            'causer_id' => $this->causer?->getKey() ?? (auth()->check() ? auth()->id() : null),
        ]);
    }
}