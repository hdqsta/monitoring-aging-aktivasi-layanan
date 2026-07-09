<?php

use App\Http\Controllers\AgingSettingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\NoteWeeklyController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectCleanupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard — accessible by all authenticated roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/projects/{project}/detail', [ProjectController::class, 'detail'])->name('projects.detail');

    // === Routes for Admin, Officer, and PTL (project access) ===
    Route::middleware(['role:Admin,Officer,PTL'])->group(function () {
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

        // Admin only bulk actions (must be before resource to avoid shadowing)
        Route::middleware(['role:Admin'])->group(function () {
            Route::delete('/projects/bulk-delete', [ProjectController::class, 'bulkDelete'])->name('projects.bulk-delete');
            Route::delete('/projects/delete-all', [ProjectController::class, 'deleteAll'])->name('projects.delete-all');
        });

        Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

        // Resource route untuk proyek (kecuali index dan show karena sudah ada di atas)
        Route::resource('projects', ProjectController::class)->except(['index', 'show']);

        // Endpoint khusus untuk update status saja
        Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.status.update');

        // PTL progress form page
        Route::get('/projects/{project}/progress-form', [ProjectController::class, 'progressForm'])
            ->middleware('can:update,project')
            ->name('projects.progress.form');

        // PTL progress update — uses UpdateProgressRequest (Workflow Lock on pa_constraint)
        Route::put('/projects/{project}/progress', [ProjectController::class, 'updateProgress'])
            ->middleware('can:update,project')
            ->name('projects.progress.update');

        // Note Weekly — PTL only (authorization enforced in controller/FormRequest)
        Route::get('/projects/{project}/notes', [NoteWeeklyController::class, 'index'])->name('projects.notes.index');
        Route::post('/projects/{project}/notes', [NoteWeeklyController::class, 'store'])->name('projects.notes.store');
    });

    // === Routes for Admin and Officer (data ingestion) ===
    Route::middleware(['role:Admin,Officer'])->group(function () {
        Route::get('/import', [ImportController::class, 'index'])->name('import.index');
        Route::get('/import/preview', [ImportController::class, 'previewGet'])->name('import.preview');
        Route::post('/import/preview', [ImportController::class, 'preview'])->name('import.preview');
        Route::post('/import/process', [ImportController::class, 'process'])->name('import.process');
    });

    // === Routes for Admin only (full CRUD) ===
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/project-backup/download/{filename}', [ProjectController::class, 'downloadBackup'])->name('project-backup.download');
        // allow bulk actions (update) for project cleanup — used by modal "Hapus Terpilih"
        Route::post('/project-cleanup/backup-all', [ProjectCleanupController::class, 'backupAll'])->name('project-cleanup.backup-all');
        Route::post('/project-cleanup/{picSubBidang}/backup-region', [ProjectCleanupController::class, 'backupRegion'])->name('project-cleanup.backup-region');
        Route::post('/project-cleanup/{picSubBidang}/backup-selected', [ProjectCleanupController::class, 'backupSelected'])->name('project-cleanup.backup-selected');
        Route::put('/project-cleanup/{picSubBidang}', [ProjectCleanupController::class, 'update'])->name('project-cleanup.update');
        Route::resource('project-cleanup', ProjectCleanupController::class)->except(['store', 'edit', 'create', 'show', 'update']);
        Route::get('/project-cleanup/{picSubBidang}/projects', [ProjectCleanupController::class, 'getProjects'])->name('project-cleanup.projects');
        Route::resource('users', UserController::class);

        // Activity Logs (Audit Trail)
        Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Region Mapping (Kamus Pemetaan)
        Route::resource('region-mappings', \App\Http\Controllers\RegionMappingController::class)->only(['index', 'store', 'update']);

        // Aging Settings — konfigurasi threshold oleh Admin
        Route::post('/admin/aging-settings', [AgingSettingController::class, 'update'])->name('admin.aging-settings.update');
    });

    // === Manager route group — read-only global access ===
    Route::middleware(['role:Manager'])->group(function () {
        Route::get('/executive/projects', [ProjectController::class, 'index'])->name('executive.projects.index');
        Route::get('/executive/projects/{project}', [ProjectController::class, 'show'])->name('executive.projects.show');
        Route::get('/executive/projects/{project}/notes', [NoteWeeklyController::class, 'index'])->name('executive.projects.notes.index');

        // Escalation routes
        Route::post('/notifications/escalate-ptl/{ptlId}', [NotificationController::class, 'escalateAllPtl'])->name('notifications.escalate-ptl');
        Route::post('/projects/{project}/escalate-notification', [NotificationController::class, 'escalateProject'])->name('projects.escalate-notification');

        // PDF Export (DFD 8.0)
        Route::get('/executive/export-pdf', [ReportController::class, 'exportManagerPdf'])->name('executive.export-pdf');
        Route::get('/executive/reports', [ReportController::class, 'myReports'])->name('executive.reports');
        Route::get('/executive/reports/{reportDownload}/download', [ReportController::class, 'downloadPdf'])->name('executive.reports.download');
    });

    // Notifikasi (Officer & PTL only)
    Route::middleware(['role:Officer,PTL'])->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    });

    // Reset notifikasi PTL
    Route::middleware(['role:PTL'])->group(function () {
        Route::post('/notifications/reset-ptl', [NotificationController::class, 'resetPtlNotifications'])->name('notifications.reset-ptl');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';