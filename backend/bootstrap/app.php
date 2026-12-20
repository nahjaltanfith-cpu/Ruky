<?php

declare(strict_types=1);

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            // Public API: read-only content + rate-limited public forms.
            Route::middleware(['api', 'throttle:public-api'])
                ->prefix('api/v1/public')
                ->name('public.')
                ->group(base_path('routes/api/public.php'));

            // Session authentication for the CMS (Sanctum SPA cookies).
            Route::middleware(['api'])
                ->prefix('api/v1/auth')
                ->name('auth.')
                ->group(base_path('routes/api/auth.php'));

            // Admin API: authenticated, active users only; each action is
            // authorised again by a Policy.
            Route::middleware(['api', 'auth:sanctum', 'active', 'throttle:admin-api'])
                ->prefix('api/v1/admin')
                ->name('admin.')
                ->group(base_path('routes/api/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Sanctum: treat requests from the SPA origin as stateful (cookie session + CSRF).
        $middleware->statefulApi();

        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
        ]);

        // Trust only the proxies named in TRUSTED_PROXIES (e.g. load balancer IPs).
        $proxies = env('TRUSTED_PROXIES');
        if (is_string($proxies) && $proxies !== '') {
            $middleware->trustProxies(at: array_map('trim', explode(',', $proxies)));
        }

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson(),
        );

        // Do not reveal model class names or IDs in 404 responses.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') && $e->getPrevious() instanceof ModelNotFoundException) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }

            return null;
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'This action is unauthorized.'], 403);
            }

            return null;
        });

        $exceptions->dontFlash(['current_password', 'password', 'password_confirmation']);
    })->create();
