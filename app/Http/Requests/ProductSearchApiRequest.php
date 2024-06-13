<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductSearchApiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search_key'  => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:main_categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'search_key.string'   => 'The search key must be a string.',
            'category_id.integer' => 'The category ID must be an integer.',
            'category_id.exists'  => 'The selected category ID is invalid.',
        ];
    }
}
