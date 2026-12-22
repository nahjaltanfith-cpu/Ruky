<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Enums\SiteSectionKey;
use App\Models\SiteSection;
use Database\Seeders\SiteSectionsSeeder;

final class SiteSectionTest extends AdminTestCase
{
    /** @return array<string, array<string, mixed>> */
    private function defaults(): array
    {
        /** @var array<string, array<string, mixed>> */
        return json_decode((string) file_get_contents(database_path('data/site-sections.json')), true);
    }

    public function test_the_shipped_content_passes_every_section_rule(): void
    {
        $this->actingAsRole(Role::Editor);

        foreach (SiteSectionKey::cases() as $key) {
            $this->putJson("/api/v1/admin/sections/{$key->value}", $this->defaults()[$key->value])
                ->assertOk()
                ->assertJsonPath('data.key', $key->value);
        }

        $this->assertSame(count(SiteSectionKey::cases()), SiteSection::query()->count());
    }

    public function test_seeder_never_overwrites_edited_content(): void
    {
        $this->seed(SiteSectionsSeeder::class);
        $this->actingAsRole(Role::Editor);
        $identity = ['vision' => 'رؤية معدلة', 'mission' => 'رسالة', 'mission_short' => 'رسالة', 'aim' => 'هدف'];
        $this->putJson('/api/v1/admin/sections/identity', $identity)->assertOk();

        $this->seed(SiteSectionsSeeder::class);

        $this->assertSame('رؤية معدلة', SiteSection::query()->where('key', 'identity')->sole()->data['vision']);
    }

    public function test_seeder_adds_fields_added_after_launch_without_touching_edits(): void
    {
        // A section saved before the home hero text became editable: no hero_title / hero_lead.
        SiteSection::query()->create(['key' => 'about', 'data' => ['home_lead' => 'تعريف معدل', 'page_title' => 'من نحن']]);

        $this->seed(SiteSectionsSeeder::class);

        $data = SiteSection::query()->where('key', 'about')->sole()->data;
        $this->assertSame('تعريف معدل', $data['home_lead']);
        $this->assertArrayHasKey('hero_title', $data);
        $this->assertNotSame('', $data['hero_title']);
        $this->assertArrayHasKey('hero_lead', $data);
    }

    public function test_author_cannot_edit_site_content(): void
    {
        $this->actingAsRole(Role::Author);

        $this->getJson('/api/v1/admin/sections')->assertForbidden();
        $this->putJson('/api/v1/admin/sections/values', $this->defaults()['values'])->assertForbidden();
    }

    public function test_goals_are_locked_to_five(): void
    {
        $this->actingAsRole(Role::Editor);
        $goals = $this->defaults()['goals'];

        $four = $goals;
        array_pop($four['items']);
        $this->putJson('/api/v1/admin/sections/goals', $four)->assertUnprocessable()->assertJsonValidationErrors('items');

        $six = $goals;
        $six['items'][] = $goals['items'][0];
        $this->putJson('/api/v1/admin/sections/goals', $six)->assertUnprocessable()->assertJsonValidationErrors('items');
    }

    public function test_values_can_grow_past_five(): void
    {
        $this->actingAsRole(Role::Editor);
        $values = $this->defaults()['values'];
        $values['items'][] = ['title' => 'المسؤولية', 'text' => 'نص القيمة السادسة.'];

        $this->putJson('/api/v1/admin/sections/values', $values)->assertOk()->assertJsonCount(6, 'data.data.items');
    }

    public function test_fields_without_a_rule_are_not_stored(): void
    {
        $this->actingAsRole(Role::Editor);
        $values = $this->defaults()['values'];
        $values['script'] = '<script>alert(1)</script>';
        $values['items'][0]['onclick'] = 'x';

        $this->putJson('/api/v1/admin/sections/values', $values)->assertOk();

        $data = SiteSection::query()->where('key', 'values')->sole()->data;
        $this->assertArrayNotHasKey('script', $data);
        $this->assertArrayNotHasKey('onclick', $data['items'][0]);
    }

    public function test_only_site_files_and_safe_links_are_accepted(): void
    {
        $this->actingAsRole(Role::Editor);

        $goals = $this->defaults()['goals'];
        foreach (['https://evil.example/x.png', '/storage/media/../../.env', 'javascript:alert(1)'] as $bad) {
            $goals['image'] = $bad;
            $this->putJson('/api/v1/admin/sections/goals', $goals)->assertUnprocessable()->assertJsonValidationErrors('image');
        }
        $goals['image'] = '/storage/media/2026/12/0d6c3a2e-1f7b-4c1e-9d0a-2b3c4d5e6f70.webp';
        $this->putJson('/api/v1/admin/sections/goals', $goals)->assertOk();

        $paths = $this->defaults()['paths'];
        foreach (['javascript:alert(1)', '//evil.example', 'http://insecure.example'] as $bad) {
            $paths['items'][0]['cta_link'] = $bad;
            $this->putJson('/api/v1/admin/sections/paths', $paths)->assertUnprocessable()->assertJsonValidationErrors('items.0.cta_link');
        }
    }

    public function test_the_bylaws_document_must_be_a_site_pdf_with_pages(): void
    {
        $this->actingAsRole(Role::Editor);

        $bylaws = $this->defaults()['bylaws'];
        foreach (['https://evil.example/x.pdf', '/storage/media/2026/12/0d6c3a2e-1f7b-4c1e-9d0a-2b3c4d5e6f70.webp'] as $bad) {
            $bylaws['document']['href'] = $bad;
            $this->putJson('/api/v1/admin/sections/bylaws', $bylaws)->assertUnprocessable()->assertJsonValidationErrors('document.href');
        }

        $bylaws = $this->defaults()['bylaws'];
        $bylaws['document']['pages'] = [];
        $this->putJson('/api/v1/admin/sections/bylaws', $bylaws)->assertUnprocessable()->assertJsonValidationErrors('document.pages');
    }

    public function test_the_board_keeps_at_least_one_member_and_no_extra_fields(): void
    {
        $this->actingAsRole(Role::Editor);

        $board = $this->defaults()['board'];
        $this->putJson('/api/v1/admin/sections/board', [...$board, 'members' => []])
            ->assertUnprocessable()->assertJsonValidationErrors('members');

        // Only name and role are stored for a member (never an ID number).
        $board['members'][0]['national_id'] = '1000000000';
        $this->putJson('/api/v1/admin/sections/board', $board)->assertOk();
        $this->assertArrayNotHasKey('national_id', SiteSection::query()->where('key', 'board')->value('data')['members'][0]);
    }

    public function test_unknown_section_is_not_found(): void
    {
        $this->actingAsRole(Role::Admin);

        $this->putJson('/api/v1/admin/sections/users', ['x' => 1])->assertNotFound();
    }

    public function test_public_api_serves_the_latest_saved_content(): void
    {
        $this->seed(SiteSectionsSeeder::class);
        $this->getJson('/api/v1/public/sections')->assertOk()->assertJsonPath('data.values.items.0.title', 'الإتقان والجودة');

        $this->actingAsRole(Role::Editor);
        $values = $this->defaults()['values'];
        $values['items'][0]['title'] = 'الجودة';
        $this->putJson('/api/v1/admin/sections/values', $values)->assertOk();

        $this->getJson('/api/v1/public/sections')
            ->assertOk()
            ->assertJsonPath('data.values.items.0.title', 'الجودة')
            ->assertJsonMissingPath('data.values.updated_by');
    }

    public function test_public_sections_are_revalidated_on_every_load(): void
    {
        // A saved change must show at once, also in the browser that loaded the site a moment ago.
        $response = $this->get('/api/v1/public/sections')->assertOk();

        $this->assertStringContainsString('no-cache', (string) $response->headers->get('Cache-Control'));
        $this->assertNotEmpty($response->headers->get('ETag'));
    }
}
