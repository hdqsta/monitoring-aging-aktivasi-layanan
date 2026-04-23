<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes untuk Admin, Staff Aktivasi, dan PTL (bisa lihat proyek)
    Route::middleware(['role:Admin,Staff Aktivasi,PTL'])->group(function () {
        // Routes untuk lihat proyek (read-only)
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        
        // Admin only bulk actions (must be before resource to avoid shadowing)
        Route::middleware(['role:Admin'])->group(function () {
            Route::delete('/projects/bulk-delete', [ProjectController::class, 'bulkDelete'])->name('projects.bulk-delete');
            Route::delete('/projects/delete-all', [ProjectController::class, 'deleteAll'])->name('projects.delete-all');
        });

        Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{project}/detail', [ProjectController::class, 'detail'])->name('projects.detail');

        // Resource route untuk proyek (kecuali index dan show karena sudah ada di atas)
        Route::resource('projects', ProjectController::class)->except(['index', 'show']);

        // Endpoint khusus untuk update status saja
        Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.status.update');
    });

    // Routes khusus untuk Admin dan Staff Aktivasi
    Route::middleware(['role:Admin,Staff Aktivasi'])->group(function () {
        Route::get('/import', [ImportController::class, 'index'])->name('import.index');
        Route::get('/import/preview', [ImportController::class, 'previewGet'])->name('import.preview');
        Route::post('/import/preview', [ImportController::class, 'preview'])->name('import.preview');
        Route::post('/import/process', [ImportController::class, 'process'])->name('import.process');
    });

    // Routes untuk Admin saja (full CRUD)
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('regions', RegionController::class)->except(['store', 'edit', 'create', 'show', 'update']);
        Route::post('/projects/reset-all', [ProjectController::class, 'resetAllAgingLevels'])->name('projects.reset-all');
        Route::get('/regions/{picSubBidang}/projects', [RegionController::class, 'getProjects'])->name('regions.projects');
        Route::resource('users', UserController::class);
    });

    // Notifikasi (Staff Aktivasi & PTL only)
    Route::middleware(['role:Staff Aktivasi,PTL'])->group(function () {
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