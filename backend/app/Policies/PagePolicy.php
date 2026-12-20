<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Page;
use App\Models\User;

final class PagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::PagesView->value);
    }

    public function view(User $user, Page $page): bool
    {
        return $user->can(Permission::PagesView->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::PagesCreate->value);
    }

    public function update(User $user, Page $page): bool
    {
        return $user->can(Permission::PagesUpdate->value);
    }

    public function delete(User $user, Page $page): bool
    {
        return $user->can(Permission::PagesDelete->value);
    }

    public function publish(User $user): bool
    {
        return $user->can(Permission::PagesPublish->value);
    }
}
