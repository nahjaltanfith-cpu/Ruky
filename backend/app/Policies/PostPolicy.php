<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Post;
use App\Models\User;

/**
 * Authors work on their own posts only (IDOR protection); editors and
 * above hold the ".any" permissions.
 */
final class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::PostsView->value);
    }

    public function view(User $user, Post $post): bool
    {
        return $this->update($user, $post);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::PostsCreate->value);
    }

    public function update(User $user, Post $post): bool
    {
        return $user->can(Permission::PostsUpdateAny->value)
            || ($user->can(Permission::PostsUpdateOwn->value) && $post->isOwnedBy($user));
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->can(Permission::PostsDeleteAny->value)
            || ($user->can(Permission::PostsDeleteOwn->value) && $post->isOwnedBy($user));
    }

    public function publish(User $user): bool
    {
        return $user->can(Permission::PostsPublish->value);
    }
}
