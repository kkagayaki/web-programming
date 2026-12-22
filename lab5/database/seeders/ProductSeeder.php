<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Database\Factories\ProductFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        fake()->seed(2102);
        $ids = Category::pluck('id', 'slug');
        foreach (['City', 'Tour', 'Style', 'Prime'] as $edition) {
            foreach (ProductFactory::MODELS as $type => $model) {
                $title = "$model $edition";
                $slug = Str::slug($title);
                $row = Product::factory()->make([
                    'category_id' => $ids[$type], 'title' => $title, 'slug' => $slug,
                    'contact_email' => "$slug@example.org",
                ]);
                Product::firstOrCreate(['slug' => $slug], $row->toArray());
            }
        }
    }
}
