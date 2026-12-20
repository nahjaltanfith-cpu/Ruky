<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\ContactMessage;
use App\Models\User;

final class ContactMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::MessagesView->value);
    }

    public function view(User $user, ContactMessage $message): bool
    {
        return $user->can(Permission::MessagesView->value);
    }

    public function delete(User $user, ContactMessage $message): bool
    {
        return $user->can(Permission::MessagesDelete->value);
    }
}
