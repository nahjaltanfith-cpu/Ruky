<?php

declare(strict_types=1);

use App\Enums\SiteSectionKey;
use App\Http\Controllers\Api\Admin\AuditLogController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\ContactMessageController;
use App\Http\Controllers\Api\Admin\MediaController;
use App\Http\Controllers\Api\Admin\PageController;
use App\Http\Controllers\Api\Admin\PostController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\SiteSectionController;
use App\Http\Controllers\Api\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
| Admin API (/api/v1/admin): auth:sanctum + active user (bootstrap/app.php).
| Every action is authorised by its Policy in the Form Request or controller.
*/

Route::apiResource('pages', PageController::class);
Route::apiResource('posts', PostController::class);
Route::apiResource('categories', CategoryController::class);

Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media'])
    ->except('store');
Route::post('media', [MediaController::class, 'store'])
    ->middleware('throttle:uploads')
    ->name('media.store');

Route::apiResource('users', UserController::class);

Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

// Editable parts of the public site (vision, values, programs, governance files...).
Route::get('sections', [SiteSectionController::class, 'index'])->name('sections.index');
Route::put('sections/{key}', [SiteSectionController::class, 'update'])
    ->whereIn('key', SiteSectionKey::values())
    ->name('sections.update');

Route::apiResource('messages', ContactMessageController::class)
    ->parameters(['messages' => 'message'])
    ->only(['index', 'show', 'destroy']);

Route::get('audit-logs', AuditLogController::class)->name('audit-logs.index');
