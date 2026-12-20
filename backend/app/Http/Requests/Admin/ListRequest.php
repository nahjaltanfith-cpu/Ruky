<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\ListFilters;
use App\Enums\ContentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Query string for admin list endpoints. Authorization is done by the
 * controller's `viewAny` check, which knows the resource.
 */
final class ListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', Rule::enum(ContentStatus::class)],
            'category_id' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:'.ListFilters::MAX_PER_PAGE],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    public function toFilters(): ListFilters
    {
        return new ListFilters(
            search: $this->filled('search') ? $this->string('search')->trim()->toString() : null,
            status: $this->enum('status', ContentStatus::class),
            categoryId: $this->filled('category_id') ? $this->integer('category_id') : null,
            perPage: $this->integer('per_page', (int) config('cms.pagination.admin_per_page')),
        );
    }
}
