<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public const TYPES = [
        'city' => 'Міський', 'business' => 'Бізнес', 'off-road' => 'Позашляховик',
    ];

    public function definition(): array
    {
        $slug = $this->faker->randomElement(array_keys(self::TYPES));
        return ['slug' => $slug, 'name' => self::TYPES[$slug]];
    }
}
