<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\LoginData;
use App\Enums\AuditAction;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Session login for the CMS SPA (Sanctum stateful cookies).
 *
 * Two layers against brute force: the `login` route limiter (per IP) and
 * a per-account lockout here (email + IP), as in Laravel's starter kits.
 */
final class AuthService
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 900;

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function login(LoginData $data, Request $request): User
    {
        // Session login only works for requests from a stateful SPA origin
        // (SANCTUM_STATEFUL_DOMAINS); anything else has no session.
        abort_unless($request->hasSession(), 403, 'Login is only available from the CMS application.');

        $key = $this->throttleKey($data);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            event(new Lockout($request));

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', ['seconds' => RateLimiter::availableIn($key), 'minutes' => ceil(RateLimiter::availableIn($key) / 60)]),
            ])->status(429);
        }

        $credentials = ['email' => $data->email, 'password' => $data->password];

        if (! $this->guard()->attempt($credentials, $data->remember)) {
            RateLimiter::hit($key, self::DECAY_SECONDS);
            $this->audit->log(AuditAction::LoginFailed, null, null, ['email' => $data->email]);

            throw ValidationException::withMessages(['email' => trans('auth.failed')]);
        }

        /** @var User $user */
        $user = $this->guard()->user();

        // Suspended accounts get the same generic message as wrong credentials.
        if (! $user->isActive()) {
            $this->guard()->logout();
            RateLimiter::hit($key, self::DECAY_SECONDS);

            throw ValidationException::withMessages(['email' => trans('auth.failed')]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate(); // session fixation

        $user->forceFill(['last_login_at' => now()])->saveQuietly();
        $this->audit->log(AuditAction::LoggedIn, $user, userId: $user->id);

        return $user;
    }

    public function updateProfile(User $user, string $name): User
    {
        $user->name = $name;
        $user->save();
        $this->audit->logChanges(AuditAction::Updated, $user);

        return $user;
    }

    /**
     * Sets a new password for the signed-in user (the request already checked the current one).
     * The session id is renewed and «remember me» tokens on other devices stop working.
     */
    public function updatePassword(User $user, string $password, Request $request): void
    {
        $user->password = $password;
        $user->setRememberToken(Str::random(60));
        $user->save();

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $this->audit->log(AuditAction::PasswordChanged, $user, userId: $user->id);
    }

    public function logout(Request $request): void
    {
        $user = $this->guard()->user();

        $this->guard()->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($user instanceof User) {
            $this->audit->log(AuditAction::LoggedOut, $user, userId: $user->id);
        }
    }

    private function guard(): StatefulGuard
    {
        /** @var StatefulGuard */
        return Auth::guard('web');
    }

    private function throttleKey(LoginData $data): string
    {
        return 'login:'.Str::transliterate(Str::lower($data->email)).'|'.$data->ipAddress;
    }
}
