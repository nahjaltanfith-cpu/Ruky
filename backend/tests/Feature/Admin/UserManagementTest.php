<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\User;

final class UserManagementTest extends AdminTestCase
{
    private const PASSWORD = 'Str0ng!Passw0rd#';

    public function test_admin_cannot_grant_super_admin(): void
    {
        $this->actingAsRole(Role::Admin);

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Mallory',
            'email' => 'mallory@example.com',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'status' => 'active',
            'roles' => ['super_admin'],
        ])->assertForbidden();
    }

    public function test_admin_cannot_edit_a_super_admin(): void
    {
        $this->actingAsRole(Role::Admin);
        $root = User::factory()->withRole(Role::SuperAdmin)->create();

        $this->putJson("/api/v1/admin/users/{$root->id}", [
            'name' => 'x', 'email' => $root->email, 'status' => 'suspended', 'roles' => ['author'],
        ])->assertForbidden();
    }

    public function test_weak_passwords_are_rejected(): void
    {
        $this->actingAsRole(Role::Admin);

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Weak', 'email' => 'weak@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
            'status' => 'active', 'roles' => ['author'],
        ])->assertUnprocessable()->assertJsonValidationErrors('password');
    }

    public function test_editor_cannot_manage_users(): void
    {
        $this->actingAsRole(Role::Editor);

        $this->getJson('/api/v1/admin/users')->assertForbidden();
    }

    public function test_suspended_user_is_blocked(): void
    {
        $user = User::factory()->withRole(Role::Admin)->suspended()->create();
        $this->actingAs($user, 'web');

        $this->getJson('/api/v1/admin/pages')->assertForbidden();
    }
}
