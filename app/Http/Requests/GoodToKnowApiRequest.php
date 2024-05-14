<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;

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
        $get_attributes = Schema::getColumnListing('good_to_knows');

        return [
            'page' => 'numeric',
            'limit' => 'numeric',
            'search_query' => 'string',
            'sort_type' => 'in:desc,asc',
            'sort_by' => 'in:'.implode(',', $get_attributes).'|nullable',
        ];
    }
}
