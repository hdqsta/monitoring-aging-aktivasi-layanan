<?php

namespace App\Helpers;

use App\Models\AgingSetting;

class AgingHelper
{
    public static function getSettings()
    {
        return AgingSetting::first() ?? new AgingSetting([
            'warning_days' => 1,
            'critical_days' => 8,
            'overdue_days' => 14,
        ]);
    }
}

// $setting = \App\Models\AgingSetting::first();
//       $setting->update([
//           'warning_days' => 10,  
//           'critical_days' => 20,  
//          'overdue_days' => 45     
//    ]);