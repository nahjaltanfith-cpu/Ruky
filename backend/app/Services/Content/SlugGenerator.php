<?php

declare(strict_types=1);

namespace App\Services\Content;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

final class SlugGenerator
{
    /**
     * Unique slug for the model's table, including soft-deleted rows
     * (the column has a unique index).
     *
     * @param  class-string<Model>  $modelClass
     */
    public function unique(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        // Str::slug drops Arabic letters with the default language; keep
        // Unicode letters and digits so Arabic titles produce readable slugs.
        $base = Str::slug($source, '-', null) ?: Str::lower(Str::random(8));
        $base = Str::limit($base, 180, '');

        $slug = $base;
        $suffix = 2;

        while ($this->exists($modelClass, $slug, $ignoreId)) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    /** @param class-string<Model> $modelClass */
    private function exists(string $modelClass, string $slug, ?int $ignoreId): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)
            ? $modelClass::withTrashed()
            : $modelClass::query();

        return $query
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists();
    }
}
