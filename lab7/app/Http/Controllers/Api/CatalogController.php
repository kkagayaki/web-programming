<?php

namespace App\Http\Controllers\Api;

use App\Data\CatalogFilterData;
use App\Http\Requests\CatalogFilterRequest;
use App\Services\CatalogService;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogService $catalog) {}

    public function index(CatalogFilterRequest $request): AnonymousResourceCollection
    {
        $filters = CatalogFilterData::fromArray($request->validated());
        $items = $this->catalog->paginate($filters);

        return ProductResource::collection($items);
    }

    public function show(string $slug): ProductResource
    {
        $product = $this->catalog->findBySlug($slug);

        return new ProductResource($product);
    }
}
