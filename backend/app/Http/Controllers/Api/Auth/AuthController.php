<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\Admin\AuthUserResource;
use App\Models\User;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $auth,
    ) {}

    public function login(LoginRequest $request): AuthUserResource
    {
        return AuthUserResource::make($this->auth->login($request->toData(), $request));
    }

    public function me(Request $request): AuthUserResource
    {
        return AuthUserResource::make($request->user());
    }

    public function updateProfile(UpdateProfileRequest $request): AuthUserResource
    {
        /** @var User $user */
        $user = $request->user();

        return AuthUserResource::make($this->auth->updateProfile($user, $request->name()));
    }

    public function updatePassword(UpdatePasswordRequest $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $this->auth->updatePassword($user, $request->password(), $request);

        return response()->noContent();
    }

    public function logout(Request $request): Response
    {
        $this->auth->logout($request);

        return response()->noContent();
    }
}
