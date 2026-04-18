<?php

namespace App\Helpers;

use App\Models\AgingSetting;

class AgingHelper
{
    public static function getSettings()
    {
        return AgingSetting::first() ?? new AgingSetting([
            'warning_days' => 7,
            'critical_days' => 14,
            'overdue_days' => 30,
        ]);
    }
}