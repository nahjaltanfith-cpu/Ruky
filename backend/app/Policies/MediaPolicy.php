<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Media;
use App\Models\User;

final class MediaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::MediaView->value);
    }

    public function view(User $user, Media $media): bool
    {
        return $user->can(Permission::MediaView->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::MediaUpload->value);
    }

    public function update(User $user, Media $media): bool
    {
        return $user->can(Permission::MediaDeleteAny->value)
            || ($user->can(Permission::MediaUpload->value) && $media->isOwnedBy($user));
    }

    public function delete(User $user, Media $media): bool
    {
        return $user->can(Permission::MediaDeleteAny->value)
            || ($user->can(Permission::MediaUpload->value) && $media->isOwnedBy($user));
    }
}
