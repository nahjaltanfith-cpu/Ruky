<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
| CMS authentication (/api/v1/auth). Sanctum SPA mode: the SPA first calls
| GET /sanctum/csrf-cookie, then logs in; the session lives in an HttpOnly
| cookie and every write carries the X-XSRF-TOKEN header.
*/

Route::post('login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login');

Route::middleware(['auth:sanctum', 'active'])->group(function (): void {
    Route::get('me', [AuthController::class, 'me'])->name('me');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // «حسابي»: every signed-in user, whatever the role, edits their own name and password.
    Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('password', [AuthController::class, 'updatePassword'])
        ->middleware('throttle:login')
        ->name('password.update');
});
