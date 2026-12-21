<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Public\CategoryController;
use App\Http\Controllers\Api\Public\ContactMessageController;
use App\Http\Controllers\Api\Public\PageController;
use App\Http\Controllers\Api\Public\PostController;
use App\Http\Controllers\Api\Public\SettingController;
use App\Http\Controllers\Api\Public\SiteSectionController;
use Illuminate\Support\Facades\Route;

/*
| Public API (/api/v1/public): read-only content for the website.
| Responses are cached server-side (PublicContentCache) and by browsers/CDNs.
*/

// The editable site sections: the browser revalidates on every load (a cheap 304 via the ETag), so a change
// saved in the dashboard shows at once, also in the editor's own browser. The server cache stays in front.
Route::get('sections', SiteSectionController::class)
    ->middleware('cache.headers:public;no_cache;etag')
    ->name('sections');

Route::middleware('cache.headers:public;max_age='.config('cms.public_http_max_age').';etag')->group(function (): void {
    Route::get('settings', SettingController::class)->name('settings');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('posts/{slug}', [PostController::class, 'show'])->name('posts.show');

    Route::get('pages/{slug}', [PageController::class, 'show'])->name('pages.show');
});

// The only public write: rate limited and protected by a honeypot field.
Route::post('contact', ContactMessageController::class)
    ->middleware('throttle:public-forms')
    ->name('contact.store');
