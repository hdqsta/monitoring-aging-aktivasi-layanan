<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgingSetting extends Model
{
    protected $fillable = ['warning_days', 'critical_days', 'overdue_days'];

    protected $casts = [
        'warning_days' => 'integer',
        'critical_days' => 'integer',
        'overdue_days' => 'integer',
    ];
}
