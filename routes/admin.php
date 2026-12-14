<?php

use App\Http\Controllers\Backend\AboutSectionController;
use App\Http\Controllers\Backend\AchievementController;
use App\Http\Controllers\Backend\AlbumController;
use App\Http\Controllers\Backend\AlbumImageController;
use App\Http\Controllers\Backend\CareerController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\ConcernController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ManagementController;
use App\Http\Controllers\Backend\NewsEventController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\ProjectImageController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Middleware\CheckUploads;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified', CheckUploads::class,
])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('sliders', SliderController::class);
    Route::post('sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('sliders.toggle');

    Route::resource('about-sections', AboutSectionController::class)->only(['index', 'edit', 'update']);

    Route::resource('clients', ClientController::class)->except('show');

    Route::resource('managements', ManagementController::class)->only(['index', 'edit', 'update']);

    Route::post('concerns/reorder', [ConcernController::class, 'reorder'])->name('concerns.reorder');
    Route::resource('concerns', ConcernController::class)->except('show');

    Route::post('albums/reorder', [AlbumController::class, 'reorder'])->name('albums.reorder');
    Route::resource('albums', AlbumController::class)->except('show');
    Route::post('albums/{album}/images', [AlbumImageController::class, 'store'])->name('albums.images.store');
    Route::post('albums/{album}/images/reorder', [AlbumImageController::class, 'reorder'])->name('albums.images.reorder');
    Route::put('album-images/{image}', [AlbumImageController::class, 'update'])->name('album-images.update');
    Route::delete('album-images/{image}', [AlbumImageController::class, 'destroy'])->name('album-images.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::post('achievements/reorder', [AchievementController::class, 'reorder'])->name('achievements.reorder');
        Route::get('achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::post('achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::delete('achievements/{achievement}', [AchievementController::class, 'destroy'])->name('achievements.destroy');
        Route::post('projects/reorder', [ProjectController::class, 'reorder'])->name('projects.reorder');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::post('projects/{project}/images', [ProjectImageController::class, 'store'])->name('projects.images.store');
        Route::post('projects/{project}/images/reorder', [ProjectImageController::class, 'reorder'])->name('projects.images.reorder');
        Route::delete('project-images/{image}', [ProjectImageController::class, 'destroy'])->name('project-images.destroy');
        Route::resource('news-events', NewsEventController::class)->except('show');
        Route::resource('careers', CareerController::class)->except('show');
    });

    Route::resource('contacts', ContactController::class)->only(['index', 'destroy']);

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
