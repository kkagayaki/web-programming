<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreProductRequest;
use App\Http\Requests\Api\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final class ProductController extends Controller
{
    public function __construct(private readonly ProductService $service) {}
    public function index(): AnonymousResourceCollection { return ProductResource::collection($this->service->all()); }
    public function store(StoreProductRequest $request): ProductResource
    {
        /** @status 201 */
        return new ProductResource($this->service->create($request->validated()));
    }
    public function show(Product $product): ProductResource { return new ProductResource($product->load('category')); }
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        return new ProductResource($this->service->update($product, $request->validated()));
    }
    public function destroy(Product $product): Response
    {
        $this->service->delete($product);
        return response()->noContent();
    }
}
