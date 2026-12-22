<?php

namespace App\Services;

use Faker\Factory;
use Illuminate\Support\Str;

final class CatalogService
{
    private array $items = [];

    public function __construct()
    {
        $profile = config('catalog.profiles.'.config('catalog.variant'));
        $faker = Factory::create('uk_UA');
        $faker->seed((int) $profile['seed']);
        $models = [
            ['Terra X', 'terra', 'crossover', 2, 'one', 'Висока посадка та просторий багажник зручні для сімейних поїздок.'],
            ['Aurora S', 'aurora', 'sedan', 1, 'two', 'Окремий багажник і просторий задній ряд для далеких маршрутів.'],
            ['Volt E', 'volt', 'hatchback', 0, 'three', 'Компактний кузов полегшує паркування на міських вулицях.'],
        ];

        for ($i = 0; $i < config('catalog.count'); $i++) {
            [$model, $brand, $body, $index, $frame, $text] = $models[$i % 3];
            $category = $profile['categories'][$index];
            $attributes = [];
            foreach ($profile['attributes'] as $key => $options) {
                $attributes[$key] = $faker->randomElement($options);
            }
            $title = $model.' '.['City','Tour','Style','Prime'][intdiv($i, 3)];
            $root = $slug = Str::slug($title);
            for ($n = 2; isset($this->items[$slug]); $n++) {
                $slug = "$root-$n";
            }
            $this->items[$slug] = [
                'id' => $i + 1, 'slug' => $slug, 'title' => $title,
                'brand' => $brand, 'body' => $body, 'category' => $category,
                'operation' => $profile['operation'],
                'price' => $faker->numberBetween(...$profile['price']),
                'currency' => $profile['currency'],
                'short_description' => implode(' · ', $attributes),
                'description' => "$category $title. $text Уточніть доступні дати й умови оренди.",
                'frame' => $frame, 'image' => 'images/catalog-atlas.png',
                'contact_name' => $faker->name(),
                'contact_phone' => $faker->numerify('+380 00 ### ## ##'),
                'contact_email' => "$slug@example.org",
                'status' => 'Активне',
                'published_at' => $faker->dateTimeBetween('2026-09-01', '2026-11-30', 'UTC')->format('d.m.Y'),
                'attributes' => $attributes,
            ];
        }
    }

    public function all(): array
    {
        return array_values($this->items);
    }

    public function featured(int $limit = 3): array
    {
        return array_slice($this->all(), 0, max(0, $limit));
    }

    public function filter(array $params): array
    {
        return array_filter($this->all(), static function ($item) use ($params) {
            foreach (['body','brand'] as $key) {
                if (!empty($params[$key]) && $params[$key] !== $item[$key]) {
                    return false;
                }
            }
            return empty($params['price_to']) || $item['price'] <= $params['price_to'];
        });
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->items[$slug] ?? null;
    }
}
