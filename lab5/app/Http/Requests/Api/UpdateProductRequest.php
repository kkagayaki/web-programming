<?php

namespace App\Http\Requests\Api;

use App\Models\Product;
use Illuminate\Validation\Rule;

final class UpdateProductRequest extends ProductRequest
{
    public function rules(): array
    {
        $id = $this->route('product')?->id;
        return [
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'slug' => ['sometimes', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($id)],
            'title' => ['sometimes', 'string', 'max:255'],
            'operation' => ['sometimes', Rule::in(Product::OPERATIONS)],
            'price' => ['sometimes', 'numeric', 'min:0', 'max:9999999999.99'],
            'currency' => ['sometimes', 'string', 'max:10'],
            'short_description' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'image' => ['sometimes', 'string', 'max:255'],
            'contact_name' => ['sometimes', 'string', 'max:255'],
            'contact_phone' => ['sometimes', 'string', 'max:255'],
            'contact_email' => ['sometimes', 'email', 'max:255'],
            'status' => ['sometimes', 'string', 'max:255'],
            'published_at' => ['sometimes', 'date_format:Y-m-d'],
            /** @var array<string, mixed> */
            'attributes' => ['sometimes', 'array'],
        ];
    }
}
