<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Category;
use App\Models\User;

final class CategoryPolicy
{
    /** Authors need the list to pick a category for their posts. */
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::CategoriesManage->value)
            || $user->can(Permission::PostsCreate->value);
    }

    public function view(User $user, Category $category): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::CategoriesManage->value);
    }

    public function update(User $user, Category $category): bool
    {
        return $user->can(Permission::CategoriesManage->value);
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->can(Permission::CategoriesManage->value);
    }
}
