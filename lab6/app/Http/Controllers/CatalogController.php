<?php

namespace App\Http\Controllers;

use App\Data\CatalogFilterData;
use App\Http\Requests\CatalogFilterRequest;
use App\Services\CatalogService;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogService $catalog) {}

    public function index(CatalogFilterRequest $request): View
    {
        $filters = CatalogFilterData::fromArray($request->validated());
        $items = $this->catalog->paginate($filters);

        return view('catalog.index', compact('filters', 'items') + ['categories' => $this->catalog->categories()]);
    }

    public function show(string $slug): View
    {
        $product = $this->catalog->findBySlug($slug);

        return view('catalog.show', compact('product'));
    }
}
