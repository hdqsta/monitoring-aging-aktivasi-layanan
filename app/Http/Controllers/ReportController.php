<?php

namespace App\Http\Controllers;

use App\Jobs\GeneratePdfJob;
use App\Models\Region;
use App\Models\ReportDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function exportManagerPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'region_id' => 'nullable|exists:regions,id',
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih tua dibanding tanggal mulai.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
            'region_id.exists' => 'Wilayah yang dipilih tidak valid.',
        ]);

        $user = auth()->user();
        $regionId = $request->region_id ?? $user->region_id;

        // Generate filename first
        $filename = 'Laporan_Monitoring_' . now()->format('Y-m-d_His') . '.pdf';

        // Insert with pending status - format will be set by job
        $reportDownload = ReportDownload::create([
            'user_id' => $user->id,
            'filename' => $filename,
            'status' => 'pending',
            'format' => null, // will be filled by job
        ]);

        // Jalankan job secara sinkron (langsung selesai tanpa antrean)
        // karena proses PDF sekarang sudah sangat cepat (~3 detik)
        GeneratePdfJob::dispatchSync(
            $reportDownload->id,
            $request->start_date,
            $request->end_date,
            $regionId
        );

        return back()->with('status', 'Laporan berhasil digenerate dan siap didownload.');
    }

    public function downloadPdf(ReportDownload $reportDownload)
    {
        // Guard: only owner can download
        if ($reportDownload->user_id !== auth()->id()) {
            abort(403);
        }

        if ($reportDownload->status !== 'completed') {
            return back()->with('error', 'Laporan belum selesai.');
        }

        // FIX: Get from LOCAL disk
        $path = 'reports/' . $reportDownload->filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404);
        }

        // Determine content type based on format
        $contentType = $reportDownload->format === 'csv'
            ? 'text/csv'
            : 'application/pdf';

        return Storage::disk('local')->download($path, $reportDownload->filename, [
            'Content-Type' => $contentType
        ]);
    }

    public function myReports()
    {
        $reports = ReportDownload::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        $regions = Region::where('is_active', true)->orderBy('name')->get();

        return view('reports.my', compact('reports', 'regions'));
    }
}