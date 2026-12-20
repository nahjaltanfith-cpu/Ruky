<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\CategoryData;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category instanceof Category
            ? $this->user()->can('update', $category)
            : $this->user()->can('create', Category::class);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:190', 'regex:/^[\p{L}\p{N}]+(?:-[\p{L}\p{N}]+)*$/u',
                Rule::unique('categories', 'slug')->ignore($category instanceof Category ? $category->id : null),
            ],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];
    }

    public function toData(): CategoryData
    {
        return new CategoryData(
            name: $this->string('name')->toString(),
            slug: $this->filled('slug') ? $this->string('slug')->toString() : null,
            parentId: $this->filled('parent_id') ? $this->integer('parent_id') : null,
            description: $this->input('description'),
            sortOrder: $this->integer('sort_order'),
            isActive: $this->boolean('is_active', true),
            metaTitle: $this->input('meta_title'),
            metaDescription: $this->input('meta_description'),
        );
    }
}
