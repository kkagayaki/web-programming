<?php

namespace Database\Seeders;

use App\Models\Category;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (CategoryFactory::TYPES as $slug => $name) {
            $row = Category::factory()->make(compact('slug', 'name'));
            Category::firstOrCreate(['slug' => $slug], $row->getAttributes());
        }
    }
}
