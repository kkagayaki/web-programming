<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly CatalogService $catalog) {}

    public function index(): View
    {
        return view('home', [
            'items' => $this->catalog->featured(), 'categories' => $this->catalog->categories(),
            'total' => $this->catalog->count(),
        ]);
    }
}
