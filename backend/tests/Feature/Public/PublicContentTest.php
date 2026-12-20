<?php

declare(strict_types=1);

namespace Tests\Feature\Public;

use App\Models\Post;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_post_is_visible_without_internal_fields(): void
    {
        $post = Post::factory()->published()->create();

        $this->getJson("/api/v1/public/posts/{$post->slug}")
            ->assertOk()
            ->assertJsonPath('data.slug', $post->slug)
            ->assertJsonMissingPath('data.id')
            ->assertJsonMissingPath('data.status')
            ->assertJsonMissingPath('data.author_id');
    }

    public function test_draft_and_scheduled_posts_are_hidden(): void
    {
        $draft = Post::factory()->create();
        $scheduled = Post::factory()->published()->create(['published_at' => now()->addDay()]);

        $this->getJson("/api/v1/public/posts/{$draft->slug}")->assertNotFound();
        $this->getJson("/api/v1/public/posts/{$scheduled->slug}")->assertNotFound();
        $this->getJson('/api/v1/public/posts')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_only_public_settings_are_exposed(): void
    {
        Setting::create(['group' => 'general', 'key' => 'site_name', 'value' => 'Ruky', 'is_public' => true]);
        Setting::create(['group' => 'mail', 'key' => 'secret', 'value' => 'hidden', 'is_public' => false]);

        $this->getJson('/api/v1/public/settings')
            ->assertOk()
            ->assertJsonPath('data.general.site_name', 'Ruky')
            ->assertJsonMissingPath('data.mail');
    }

    public function test_api_responses_carry_security_headers(): void
    {
        $this->getJson('/api/v1/public/categories')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_contact_form_rejects_honeypot_and_stores_plain_text(): void
    {
        $payload = ['name' => 'Sara', 'email' => 'sara@example.com', 'message' => '<script>x()</script>Hello there team'];

        $this->postJson('/api/v1/public/contact', $payload + ['website' => 'spam.example'])
            ->assertUnprocessable();

        $this->postJson('/api/v1/public/contact', $payload)->assertCreated();

        $this->assertDatabaseHas('contact_messages', ['email' => 'sara@example.com', 'message' => 'x()Hello there team']);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $payload = ['name' => 'Sara', 'email' => 'sara@example.com', 'message' => 'Hello there team'];

        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/v1/public/contact', $payload)->assertCreated();
        }

        $this->postJson('/api/v1/public/contact', $payload)->assertTooManyRequests();
    }
}
