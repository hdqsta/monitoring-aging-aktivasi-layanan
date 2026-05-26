<?php

namespace App\Http\Controllers;

use App\Models\AgingSetting;
use Illuminate\Http\Request;

class AgingSettingController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'warning_days'  => ['required', 'integer', 'min:1'],
            'critical_days' => ['required', 'integer', 'min:2'],
            'overdue_days'  => ['required', 'integer', 'min:3'],
        ]);

        // Validasi urutan logis: warning < critical < overdue
        if ($validated['warning_days'] >= $validated['critical_days']) {
            return back()
                ->withErrors(['critical_days' => 'Threshold Critical harus lebih besar dari Warning.'])
                ->withInput();
        }

        if ($validated['critical_days'] >= $validated['overdue_days']) {
            return back()
                ->withErrors(['overdue_days' => 'Threshold Overdue harus lebih besar dari Critical.'])
                ->withInput();
        }

        // Gunakan updateOrCreate — aman saat tabel kosong pasca migrate:fresh
        AgingSetting::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return back()->with('aging_saved', 'Konfigurasi threshold aging berhasil disimpan.');
    }
}
