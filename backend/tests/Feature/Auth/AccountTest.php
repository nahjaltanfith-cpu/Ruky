<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Admin\AdminTestCase;

/** «حسابي»: any signed-in user changes their own name and password. */
final class AccountTest extends AdminTestCase
{
    private const OLD = 'Old!Passw0rd#2026';

    private const NEW = 'N3w!Passw0rd#2026';

    private function signedInEditor(): User
    {
        $user = User::factory()->withRole(Role::Editor)->create(['password' => self::OLD]);
        $this->actingAs($user, 'web');

        return $user;
    }

    public function test_editor_changes_their_own_password(): void
    {
        $user = $this->signedInEditor();

        $this->putJson('/api/v1/auth/password', [
            'current_password' => self::OLD,
            'password' => self::NEW,
            'password_confirmation' => self::NEW,
        ])->assertNoContent();

        $this->assertTrue(Hash::check(self::NEW, $user->fresh()->password));
        $this->assertTrue(AuditLog::query()->where('action', 'password_changed')->where('auditable_id', $user->id)->exists());
    }

    public function test_wrong_current_password_is_refused(): void
    {
        $user = $this->signedInEditor();

        $this->putJson('/api/v1/auth/password', [
            'current_password' => 'Wrong!Passw0rd#1',
            'password' => self::NEW,
            'password_confirmation' => self::NEW,
        ])->assertUnprocessable()->assertJsonValidationErrors('current_password');

        $this->assertTrue(Hash::check(self::OLD, $user->fresh()->password));
    }

    public function test_new_password_must_be_strong_confirmed_and_different(): void
    {
        $this->signedInEditor();

        $this->putJson('/api/v1/auth/password', [
            'current_password' => self::OLD, 'password' => 'short', 'password_confirmation' => 'short',
        ])->assertUnprocessable()->assertJsonValidationErrors('password');

        $this->putJson('/api/v1/auth/password', [
            'current_password' => self::OLD, 'password' => self::NEW, 'password_confirmation' => 'other',
        ])->assertUnprocessable()->assertJsonValidationErrors('password');

        $this->putJson('/api/v1/auth/password', [
            'current_password' => self::OLD, 'password' => self::OLD, 'password_confirmation' => self::OLD,
        ])->assertUnprocessable()->assertJsonValidationErrors('password');
    }

    public function test_user_changes_their_own_name_only(): void
    {
        $user = $this->signedInEditor();

        $this->putJson('/api/v1/auth/profile', ['name' => '  محرر المحتوى  ', 'email' => 'other@example.com'])
            ->assertOk()
            ->assertJsonPath('data.name', 'محرر المحتوى')
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.roles', ['editor']);
    }

    public function test_guest_cannot_use_the_account_routes(): void
    {
        $this->putJson('/api/v1/auth/password', [])->assertUnauthorized();
        $this->putJson('/api/v1/auth/profile', ['name' => 'x'])->assertUnauthorized();
    }
}
