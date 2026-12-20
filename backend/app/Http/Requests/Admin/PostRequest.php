<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\PostData;
use App\Enums\ContentStatus;
use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Create (POST) and full update (PUT) of a post. */
final class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');
        $user = $this->user();

        $allowed = $post instanceof Post
            ? $user->can('update', $post)
            : $user->can('create', Post::class);

        if ($allowed && $this->input('status') === ContentStatus::Published->value) {
            $alreadyPublished = $post instanceof Post && $post->status === ContentStatus::Published;
            $allowed = $alreadyPublished || $user->can('publish', Post::class);
        }

        return $allowed;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:190', 'regex:/^[\p{L}\p{N}]+(?:-[\p{L}\p{N}]+)*$/u',
                Rule::unique('posts', 'slug')->ignore($post instanceof Post ? $post->id : null),
            ],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string', 'max:500000'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
            'is_featured' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'featured_media_id' => ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deleted_at')],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];
    }

    public function toData(): PostData
    {
        return new PostData(
            title: $this->string('title')->toString(),
            slug: $this->filled('slug') ? $this->string('slug')->toString() : null,
            categoryId: $this->filled('category_id') ? $this->integer('category_id') : null,
            excerpt: $this->input('excerpt'),
            content: $this->input('content'),
            status: $this->enum('status', ContentStatus::class) ?? ContentStatus::Draft,
            isFeatured: $this->boolean('is_featured'),
            publishedAt: $this->date('published_at')?->toImmutable(),
            featuredMediaId: $this->filled('featured_media_id') ? $this->integer('featured_media_id') : null,
            metaTitle: $this->input('meta_title'),
            metaDescription: $this->input('meta_description'),
        );
    }
}
