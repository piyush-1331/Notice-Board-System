<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{NoticeController, CategoryController, AttachmentController};
use App\Http\Controllers\Admin\{NoticeApprovalController, DashboardController, UserController};
use App\Http\Controllers\LoginController;

Route::get('login', [LoginController::class, 'show'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', fn() => redirect()->route('notices.index'));

    // Public notice board (all authenticated users)
    Route::resource('notices', NoticeController::class);

    // Attachment download (served through controller for access control)
    Route::get('attachments/{attachment}/download', [AttachmentController::class, 'download'])
         ->name('attachments.download');

    // ── Faculty routes ──────────────────────────────────────────────
    Route::middleware('role:faculty,admin')->group(function () {
        Route::get('my-notices', [NoticeController::class, 'myNotices'])->name('notices.mine');
    });

    // ── Admin routes ────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Approval workflow
        Route::get('approvals', [NoticeApprovalController::class, 'index'])->name('approvals.index');
        Route::patch('approvals/{notice}', [NoticeApprovalController::class, 'update'])->name('approvals.update');

        // Category management
        Route::resource('categories', CategoryController::class);

        // User management
        Route::resource('users', UserController::class)->except(['create', 'store']);
    });
});
