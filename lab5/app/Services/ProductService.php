<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ProductService
{
    public function all(): LengthAwarePaginator { return Product::with('category')->orderBy('id')->paginate(8); }
    public function create(array $data): Product { return Product::create($data)->load('category'); }
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh()->load('category');
    }
    public function delete(Product $product): void { $product->delete(); }
}
