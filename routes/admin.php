<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CarModelController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\OfferController as AdminOfferController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Models\ActivityLog;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Brands Management
    Route::resource('brands', BrandController::class);

    // Car Models Management
    Route::resource('car-models', CarModelController::class);

    // Cars Management
    Route::resource('cars', AdminCarController::class);
    // Car Images Reorder
    Route::post('cars/{car}/images/reorder', [AdminCarController::class, 'reorderImages'])->name('cars.images.reorder');
    // Car Images Regenerate
    Route::post('cars/{car}/images/regenerate', [AdminCarController::class, 'regenerateImages'])->name('cars.images.regenerate');

    // Offers Management
    Route::resource('offers', AdminOfferController::class);

    // Leads Management
    Route::get('leads', [AdminLeadController::class, 'index'])->name('leads.index');
    Route::get('leads/export', [AdminLeadController::class, 'exportCsv'])->name('leads.export');
    Route::get('leads/{lead}', [AdminLeadController::class, 'show'])->name('leads.show');
    Route::post('leads/{lead}/status', [AdminLeadController::class, 'updateStatus'])->name('leads.update-status');
    Route::post('leads/{lead}/notes', [AdminLeadController::class, 'addNote'])->name('leads.add-note');

    // Settings
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::delete('leads/{lead}', [AdminLeadController::class, 'destroy'])->name('leads.destroy');

    // Activity Logs (read-only)
    Route::get('activity-logs', function() {
        $logs = ActivityLog::with('user')->latest('id')->paginate(50);
        return view('admin.activity-logs.index', compact('logs'));
    })->middleware('permission:activity_logs.view')->name('activity-logs.index');

    // Contact Messages
    Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::delete('contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

    // Banners Management
    Route::resource('banners', BannerController::class);
    Route::post('banners/{banner}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banners.toggle-status');
    Route::post('banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder');

    // Reviews Management
    Route::resource('reviews', AdminReviewController::class);

    // Blog Management
    Route::resource('blogs', AdminBlogController::class);

    // User Management (gated by users.view / users.manage in UserController)
    Route::resource('users', UserController::class)->except(['show']);

    // Roles & Permissions (super admin only)
    Route::middleware('superadmin')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show']);
    });
});
