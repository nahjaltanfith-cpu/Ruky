<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The signed-in user, with the permissions the SPA uses to show or hide
 * UI. The API still checks every action; this list is only for display.
 *
 * @mixin User
 */
final class AuthUserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $permissions = $this->isSuperAdmin()
            ? array_column(Permission::cases(), 'value')
            : $this->getAllPermissions()->pluck('name')->values()->all();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'roles' => $this->getRoleNames()->values(),
            'permissions' => $permissions,
        ];
    }
}
