<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Http\Resources\Admin\CategoryResource;
use App\Models\Category;
use App\Services\Content\CategoryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categories,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Category::class);

        return CategoryResource::collection($this->categories->all());
    }

    public function store(CategoryRequest $request): CategoryResource
    {
        return CategoryResource::make($this->categories->create($request->toData()));
    }

    public function show(Category $category): CategoryResource
    {
        Gate::authorize('view', $category);

        return CategoryResource::make($category->loadCount('posts'));
    }

    public function update(CategoryRequest $request, Category $category): CategoryResource
    {
        return CategoryResource::make($this->categories->update($category, $request->toData()));
    }

    public function destroy(Category $category): Response
    {
        Gate::authorize('delete', $category);
        $this->categories->delete($category);

        return response()->noContent();
    }
}
