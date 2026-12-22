<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public const OPERATIONS = ['Оренда'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'published_at' => 'date:Y-m-d', 'attributes' => 'array'];
    }

    public function frame(): string
    {
        return match ($this->category->slug) {
            'off-road' => 'one', 'city' => 'three', default => 'two',
        };
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
