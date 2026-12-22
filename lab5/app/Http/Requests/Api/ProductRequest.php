<?php

namespace App\Http\Requests\Api;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('product')?->id;
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($id)],
            'title' => ['required', 'string', 'max:255'],
            'operation' => ['required', Rule::in(Product::OPERATIONS)],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'currency' => ['required', 'string', 'max:10'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
            'published_at' => ['required', 'date_format:Y-m-d'],
            /** @var array<string, mixed> */
            'attributes' => ['required', 'array'],
        ];
    }
}
