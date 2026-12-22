<?php

namespace App\Services;

use App\Data\CatalogFilterData;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CatalogService
{
    public function featured(int $limit = 3): Collection
    {
        return Product::with('category')->latest('published_at')->orderBy('id')->limit($limit)->get();
    }

    public function categories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function count(): int
    {
        return Product::count();
    }

    public function findBySlug(string $slug): Product
    {
        return Product::with('category')->where('slug', $slug)->firstOrFail();
    }

    public function paginate(CatalogFilterData $filters): LengthAwarePaginator
    {
        $query = Product::with('category');
        if ($filters->q !== null) {
            $text = '%'.strtr($filters->q, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $query->whereRaw("(title LIKE ? ESCAPE '!' OR short_description LIKE ? ESCAPE '!')", [$text, $text]);
        }
        if ($filters->category !== null) {
            $query->whereRelation('category', 'name', $filters->category);
        }
        if ($filters->operation !== null) {
            $query->where('operation', $filters->operation);
        }
        match ($filters->sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->orderByDesc('published_at'),
        };

        return $query->orderBy('id')->paginate($filters->perPage, ['*'], 'page', $filters->page)
            ->appends(['q' => $filters->q, 'category' => $filters->category,
                'operation' => $filters->operation, 'sort' => $filters->sort, 'per_page' => $filters->perPage]);
    }
}
