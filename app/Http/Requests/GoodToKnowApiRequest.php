<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GoodToKnowApiRequest extends FormRequest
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
            'page' => 'numeric',
            'limit' => 'numeric',
            'search_query' => 'string',
            'sort_type' => 'in:desc,asc',
            'sort_by' => 'in:id,name,updated_at',
        ];
    }
}
