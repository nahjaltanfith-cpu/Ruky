<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\PageData;
use App\Enums\ContentStatus;
use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Create (POST) and full update (PUT) of a page. */
final class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');
        $user = $this->user();

        $allowed = $page instanceof Page
            ? $user->can('update', $page)
            : $user->can('create', Page::class);

        // Publishing is a separate permission.
        if ($allowed && $this->input('status') === ContentStatus::Published->value) {
            $alreadyPublished = $page instanceof Page && $page->status === ContentStatus::Published;
            $allowed = $alreadyPublished || $user->can('publish', Page::class);
        }

        return $allowed;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $page = $this->route('page');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:190', 'regex:/^[\p{L}\p{N}]+(?:-[\p{L}\p{N}]+)*$/u',
                Rule::unique('pages', 'slug')->ignore($page instanceof Page ? $page->id : null),
            ],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string', 'max:500000'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
            'published_at' => ['nullable', 'date'],
            'featured_media_id' => ['nullable', 'integer', Rule::exists('media', 'id')->whereNull('deleted_at')],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];
    }

    public function toData(): PageData
    {
        return new PageData(
            title: $this->string('title')->toString(),
            slug: $this->filled('slug') ? $this->string('slug')->toString() : null,
            excerpt: $this->input('excerpt'),
            content: $this->input('content'),
            status: $this->enum('status', ContentStatus::class) ?? ContentStatus::Draft,
            publishedAt: $this->date('published_at')?->toImmutable(),
            featuredMediaId: $this->filled('featured_media_id') ? $this->integer('featured_media_id') : null,
            metaTitle: $this->input('meta_title'),
            metaDescription: $this->input('meta_description'),
        );
    }
}
