<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnmappedRegionLog extends Model
{
    protected $fillable = [
        'raw_string',
        'attempt_count',
        'last_seen_at',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];
}
