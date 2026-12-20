<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Creates the first super admin from ADMIN_EMAIL / ADMIN_PASSWORD.
 * There is no default password in code.
 */
final class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        /** @var array{name: string, email: ?string, password: ?string} $admin */
        $admin = config('cms.bootstrap_admin');

        if (empty($admin['email']) || empty($admin['password'])) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set: super admin not created.');

            return;
        }

        if (strlen($admin['password']) < 12) {
            throw new RuntimeException('ADMIN_PASSWORD must be at least 12 characters.');
        }

        $user = User::query()->where('email', strtolower($admin['email']))->first();

        if ($user === null) {
            $user = new User([
                'name' => $admin['name'],
                'email' => strtolower($admin['email']),
                'password' => $admin['password'],
            ]);
            $user->status = UserStatus::Active;
            $user->email_verified_at = now();
            $user->save();
        }

        $user->assignRole(Role::SuperAdmin->value);
    }
}
