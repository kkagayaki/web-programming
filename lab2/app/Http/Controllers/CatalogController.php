<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogService $catalog) {}

    public function index(): View
    {
        return view('catalog.index', ['items' => $this->catalog->filter(request()->only(['body','brand','price_to']))]);
    }

    public function show(string $slug): View
    {
        $item = $this->catalog->findBySlug($slug);
        abort_if($item === null, 404);

        return view('catalog.show', compact('item'));
    }
}
