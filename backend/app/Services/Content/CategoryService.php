<?php

declare(strict_types=1);

namespace App\Services\Content;

use App\DTOs\CategoryData;
use App\Enums\AuditAction;
use App\Models\Category;
use App\Services\Security\AuditLogger;
use App\Services\Security\HtmlSanitizer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class CategoryService
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly SlugGenerator $slugs,
        private readonly AuditLogger $audit,
        private readonly PublicContentCache $cache,
    ) {}

    /** @return Collection<int, Category> */
    public function all(): Collection
    {
        return Category::query()->withCount('posts')->orderBy('sort_order')->orderBy('name')->get();
    }

    /**
     * Active top-level categories with their active children.
     *
     * @return Collection<int, Category>
     */
    public function publicTree(): Collection
    {
        return Category::query()
            ->active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();
    }

    public function findActiveBySlug(string $slug): ?Category
    {
        return Category::query()
            ->active()
            ->with(['children' => fn ($q) => $q->active()])
            ->where('slug', $slug)
            ->first();
    }

    public function create(CategoryData $data): Category
    {
        return DB::transaction(function () use ($data): Category {
            $category = new Category($this->attributes($data));
            $category->slug = $this->slugs->unique(Category::class, $data->slug ?? $data->name);
            $category->save();

            $this->audit->log(AuditAction::Created, $category, null, $category->only(['name', 'slug']));
            $this->cache->flush();

            return $category;
        });
    }

    public function update(Category $category, CategoryData $data): Category
    {
        $this->guardAgainstCycle($category, $data->parentId);

        return DB::transaction(function () use ($category, $data): Category {
            $category->fill($this->attributes($data));
            $category->slug = $this->slugs->unique(Category::class, $data->slug ?? $category->slug, $category->id);
            $category->save();

            $this->audit->logChanges(AuditAction::Updated, $category);
            $this->cache->flush();

            return $category;
        });
    }

    public function delete(Category $category): void
    {
        DB::transaction(function () use ($category): void {
            $category->delete();
            $this->audit->log(AuditAction::Deleted, $category);
            $this->cache->flush();
        });
    }

    /** A category cannot become its own ancestor. */
    private function guardAgainstCycle(Category $category, ?int $parentId): void
    {
        $seen = [];

        while ($parentId !== null && ! isset($seen[$parentId])) {
            if ($parentId === $category->id) {
                throw ValidationException::withMessages([
                    'parent_id' => 'A category cannot be placed under itself or one of its children.',
                ]);
            }

            $seen[$parentId] = true;
            $parentId = Category::query()->whereKey($parentId)->value('parent_id');
        }
    }

    /** @return array<string, mixed> */
    private function attributes(CategoryData $data): array
    {
        return [
            'name' => $this->sanitizer->plain($data->name),
            'parent_id' => $data->parentId,
            'description' => $this->sanitizer->plain($data->description),
            'sort_order' => $data->sortOrder,
            'is_active' => $data->isActive,
            'meta_title' => $this->sanitizer->plain($data->metaTitle),
            'meta_description' => $this->sanitizer->plain($data->metaDescription),
        ];
    }
}
