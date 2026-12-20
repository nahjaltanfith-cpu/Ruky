<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    protected function actingAsRole(Role $role): User
    {
        $user = User::factory()->withRole($role)->create();
        // The sanctum guard caches its user; reset it when switching users in one test.
        $this->app['auth']->forgetGuards();
        $this->actingAs($user, 'web');

        return $user;
    }
}
