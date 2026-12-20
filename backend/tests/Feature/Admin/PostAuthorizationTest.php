<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\Post;

final class PostAuthorizationTest extends AdminTestCase
{
    public function test_guests_cannot_reach_the_admin_api(): void
    {
        $this->getJson('/api/v1/admin/posts')->assertUnauthorized();
    }

    public function test_author_cannot_update_or_delete_another_authors_post(): void
    {
        $this->actingAsRole(Role::Author);
        $foreign = Post::factory()->create();

        $this->getJson("/api/v1/admin/posts/{$foreign->id}")->assertForbidden();
        $this->putJson("/api/v1/admin/posts/{$foreign->id}", ['title' => 'Hijack', 'status' => 'draft'])->assertForbidden();
        $this->deleteJson("/api/v1/admin/posts/{$foreign->id}")->assertForbidden();
    }

    public function test_author_listing_contains_only_own_posts(): void
    {
        $author = $this->actingAsRole(Role::Author);
        Post::factory()->count(2)->create();
        Post::factory()->create(['author_id' => $author->id]);

        $this->getJson('/api/v1/admin/posts')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_author_cannot_publish_but_editor_can(): void
    {
        $this->actingAsRole(Role::Author);
        $this->postJson('/api/v1/admin/posts', ['title' => 'News', 'status' => 'published'])->assertForbidden();
        $this->postJson('/api/v1/admin/posts', ['title' => 'News', 'status' => 'draft'])->assertCreated();

        $this->actingAsRole(Role::Editor);
        $this->postJson('/api/v1/admin/posts', ['title' => 'News', 'status' => 'published'])
            ->assertCreated()
            ->assertJsonPath('data.status', 'published');
    }

    public function test_rich_text_is_sanitized_against_stored_xss(): void
    {
        $this->actingAsRole(Role::Editor);

        $response = $this->postJson('/api/v1/admin/posts', [
            'title' => '<b>Title</b>',
            'status' => 'draft',
            'content' => '<p onclick="steal()">Hi<script>alert(1)</script><a href="javascript:alert(1)">x</a></p>',
        ])->assertCreated();

        $content = (string) $response->json('data.content');
        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringNotContainsString('onclick', $content);
        $this->assertStringNotContainsString('javascript:', $content);
        $this->assertSame('Title', $response->json('data.title'));
    }

    public function test_changes_are_written_to_the_audit_log(): void
    {
        $editor = $this->actingAsRole(Role::Editor);

        $this->postJson('/api/v1/admin/posts', ['title' => 'Logged', 'status' => 'draft'])->assertCreated();

        $this->assertDatabaseHas('audit_logs', ['user_id' => $editor->id, 'action' => 'created']);
    }
}
