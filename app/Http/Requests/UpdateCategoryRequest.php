<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $categoryId = $this->route('category') ? $this->route('category')->id ?? $this->route('category') : null;

        return [
            'name' => ['required','string','max:255', Rule::unique('categories','name')->ignore($categoryId)],
            'description' => 'nullable|string',
            'priority' => 'nullable|integer|min:0',
            'estado' => 'required|boolean',
        ];
    }
}
