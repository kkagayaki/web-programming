<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

final class UpdateCategoryRequest extends StoreCategoryRequest
{
    public function rules(): array
    {
        $id = $this->route('category')?->id;
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($id)],
            'slug' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($id)],
        ];
    }
}
