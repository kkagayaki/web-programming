<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

final class ProductService
{
    public function all(): Collection { return Product::with('category')->orderBy('id')->get(); }
    public function create(array $data): Product { return Product::create($data)->load('category'); }
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh()->load('category');
    }
    public function delete(Product $product): void { $product->delete(); }
}
