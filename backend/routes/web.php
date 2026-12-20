<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

// This application is an API. The Vue SPA is served separately.
Route::get('/', fn () => response()->json(['name' => config('app.name'), 'status' => 'ok']));
