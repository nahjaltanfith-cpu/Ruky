<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;

/**
 * Only a super admin may touch a super admin account; nobody deletes
 * their own account from the CMS.
 */
final class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::UsersManage->value);
    }

    public function view(User $user, User $target): bool
    {
        return $user->can(Permission::UsersManage->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::UsersManage->value);
    }

    public function update(User $user, User $target): bool
    {
        return $user->can(Permission::UsersManage->value)
            && (! $target->isSuperAdmin() || $user->isSuperAdmin());
    }

    public function delete(User $user, User $target): bool
    {
        return $this->update($user, $target) && ! $user->is($target);
    }
}
