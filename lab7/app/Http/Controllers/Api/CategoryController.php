<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCategoryRequest;
use App\Http\Requests\Api\UpdateCategoryRequest;
use App\Http\Resources\Api\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Dedoc\Scramble\Attributes\Response as ApiResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final class CategoryController extends Controller
{
    public function __construct(private readonly CategoryService $service) {}
    public function index(): AnonymousResourceCollection { return CategoryResource::collection($this->service->all()); }
    public function store(StoreCategoryRequest $request): CategoryResource
    {
        /** @status 201 */
        return new CategoryResource($this->service->create($request->validated()));
    }
    public function show(Category $category): CategoryResource { return new CategoryResource($category); }
    public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
    {
        return new CategoryResource($this->service->update($category, $request->validated()));
    }
    #[ApiResponse(status: 409, description: 'Категорія містить автомобілі.', type: 'array{message: string}')]
    public function destroy(Category $category): Response
    {
        $this->service->delete($category);
        return response()->noContent();
    }
}
