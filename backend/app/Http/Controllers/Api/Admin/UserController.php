<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListRequest;
use App\Http\Requests\Admin\UserRequest;
use App\Http\Resources\Admin\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class UserController extends Controller
{
    public function __construct(
        private readonly UserService $users,
    ) {}

    public function index(ListRequest $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', User::class);

        return UserResource::collection($this->users->paginate($request->toFilters()));
    }

    public function store(UserRequest $request): UserResource
    {
        return UserResource::make($this->users->create($request->toData(), $request->user()));
    }

    public function show(User $user): UserResource
    {
        Gate::authorize('view', $user);

        return UserResource::make($user->load('roles:id,name'));
    }

    public function update(UserRequest $request, User $user): UserResource
    {
        return UserResource::make($this->users->update($user, $request->toData(), $request->user()));
    }

    public function destroy(User $user): Response
    {
        Gate::authorize('delete', $user);
        $this->users->delete($user);

        return response()->noContent();
    }
}
