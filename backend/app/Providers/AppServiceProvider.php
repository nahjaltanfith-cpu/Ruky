<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureModels();
        $this->configureAuthorization();
        $this->configurePasswords();
        $this->configureRateLimiting();

        DB::prohibitDestructiveCommands($this->app->isProduction());
    }

    private function configureModels(): void
    {
        // Lazy loading (N+1), silently discarded attributes and missing
        // attributes throw outside production.
        Model::shouldBeStrict(! $this->app->isProduction());
    }

    private function configureAuthorization(): void
    {
        Gate::before(static fn (User $user): ?bool => $user->hasRole(Role::SuperAdmin->value) ? true : null);
    }

    private function configurePasswords(): void
    {
        Password::defaults(fn (): Password => $this->app->isProduction()
            ? Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised()
            : Password::min(12)->letters()->mixedCase()->numbers()->symbols());
    }

    private function configureRateLimiting(): void
    {
        // Brute force: per IP on the login route (the per-account lockout
        // lives in AuthService).
        RateLimiter::for('login', static fn (Request $request): Limit => Limit::perMinute(10)->by($request->ip()));

        RateLimiter::for('password-reset', static fn (Request $request): Limit => Limit::perHour(5)->by($request->ip()));

        // Public forms (contact): spam protection.
        RateLimiter::for('public-forms', static fn (Request $request): array => [
            Limit::perMinute(3)->by($request->ip()),
            Limit::perDay(20)->by($request->ip()),
        ]);

        RateLimiter::for('public-api', static fn (Request $request): Limit => Limit::perMinute(120)->by($request->ip()));

        RateLimiter::for('admin-api', static fn (Request $request): Limit => Limit::perMinute(300)
            ->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip())));

        // Generous: one governance PDF uploads each of its pages as an image.
        RateLimiter::for('uploads', static fn (Request $request): Limit => Limit::perMinute(120)
            ->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip())));
    }
}
