<?php

namespace App\Services;

use App\Events\ProductCreated;
use App\Jobs\SendNewProductEmail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ProductService
{
    public function all(): LengthAwarePaginator { return Product::with('category')->orderBy('id')->paginate(8); }
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data): Product {
            $product = Product::create($data)->load('category');
            SendNewProductEmail::dispatch($product->id);
            event(new ProductCreated($product->id, $product->title, route('catalog.show', $product->slug)));

            return $product;
        });
    }
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh()->load('category');
    }
    public function delete(Product $product): void { $product->delete(); }
}
