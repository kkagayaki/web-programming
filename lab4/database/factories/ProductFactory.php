<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public const MODELS = [
        'off-road' => 'Terra X', 'business' => 'Aurora S',
        'city' => 'Volt E',
    ];

    public function definition(): array
    {
        $f = $this->faker;
        $title = $f->randomElement(self::MODELS).' '.$f->bothify('??##');
        $attrs = [
            'Коробка передач' => $f->randomElement(['Автоматична', 'Механічна']),
            'Кількість місць' => $f->randomElement([4, 5, 7]),
            'Застава' => $f->randomElement(['Не потрібна', '5 000 ₴', '10 000 ₴']),
        ];

        return [
            'category_id' => Category::factory(),
            'slug' => Str::slug($title), 'title' => $title,
            'operation' => Product::OPERATIONS[0],
            'price' => $f->numberBetween(900, 4200), 'currency' => '₴/доба',
            'short_description' => implode(' · ', $attrs),
            'description' => 'Автомобіль з клімат-контролем, камерою заднього огляду та комплектом зимових шин.',
            'image' => 'images/catalog-atlas.png',
            'contact_name' => $f->name(), 'contact_phone' => $f->numerify('+380 00 ### ## ##'),
            'contact_email' => $f->safeEmail(),
            'status' => 'Активне', 'attributes' => $attrs,
            'published_at' => $f->dateTimeBetween('2026-09-01', '2026-11-30', 'UTC')->format('Y-m-d'),
        ];
    }
}
