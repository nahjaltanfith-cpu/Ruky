<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use Database\Seeders\SettingsSeeder;

final class SettingsTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingsSeeder::class);
    }

    public function test_contact_details_and_social_links_are_saved_and_public(): void
    {
        $this->actingAsRole(Role::Admin);

        $this->putJson('/api/v1/admin/settings', ['settings' => [
            ['group' => 'contact', 'key' => 'email', 'value' => 'info@rhc.org.sa'],
            ['group' => 'contact', 'key' => 'phone', 'value' => '+966 11 000 0000'],
            ['group' => 'social', 'key' => 'links', 'value' => [['network' => 'x', 'url' => 'https://x.com/ruqi']]],
        ]])->assertOk();

        $this->getJson('/api/v1/public/settings')
            ->assertOk()
            ->assertJsonPath('data.contact.email', 'info@rhc.org.sa')
            ->assertJsonPath('data.social.links.0.url', 'https://x.com/ruqi');
    }

    public function test_unsafe_or_malformed_values_are_rejected(): void
    {
        $this->actingAsRole(Role::Admin);

        // A link shown on the public site must be https:// (never javascript:).
        $this->putJson('/api/v1/admin/settings', ['settings' => [
            ['group' => 'social', 'key' => 'links', 'value' => [['network' => 'x', 'url' => 'javascript:alert(1)']]],
        ]])->assertUnprocessable()->assertJsonValidationErrors(['settings.0.value.0.url']);

        $this->putJson('/api/v1/admin/settings', ['settings' => [
            ['group' => 'social', 'key' => 'links', 'value' => [['network' => 'myspace', 'url' => 'https://example.com']]],
        ]])->assertUnprocessable()->assertJsonValidationErrors(['settings.0.value.0.network']);

        $this->putJson('/api/v1/admin/settings', ['settings' => [
            ['group' => 'contact', 'key' => 'email', 'value' => 'not-an-email'],
        ]])->assertUnprocessable()->assertJsonValidationErrors(['settings.0.value']);
    }

    public function test_the_audit_log_names_the_changed_setting(): void
    {
        $this->actingAsRole(Role::SuperAdmin);

        $this->putJson('/api/v1/admin/settings', ['settings' => [
            ['group' => 'contact', 'key' => 'email', 'value' => 'info@rhc.org.sa'],
        ]])->assertOk();

        $this->getJson('/api/v1/admin/audit-logs?action=updated')
            ->assertOk()
            ->assertJsonPath('data.0.subject_label', 'contact.email');
    }
}
