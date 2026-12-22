<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['bail', 'nullable', 'string', 'exists:categories,name'],
            'operation' => ['bail', 'nullable', 'string', Rule::in(Product::OPERATIONS)],
            'sort' => ['sometimes', 'required', 'string', Rule::in(['newest', 'price_asc', 'price_desc'])],
            'page' => ['sometimes', 'required', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'required', 'integer', Rule::in([9, 12, 24])],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Вкажіть значення.', 'string' => 'Введіть текст.',
            'integer' => 'Вкажіть ціле число.', 'q.max' => 'Максимум 100 символів.',
            'category.exists' => 'Такої категорії немає.', 'operation.in' => 'Невідомий спосіб угоди.',
            'sort.in' => 'Невідомий порядок сортування.', 'page.min' => 'Номер сторінки має бути від 1.',
            'per_page.in' => 'Оберіть 9, 12 або 24 авто.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('catalog.index');
    }
}
