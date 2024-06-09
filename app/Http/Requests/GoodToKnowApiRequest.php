<?php

namespace App\Http\Requests;

use GuzzleHttp\Psr7\Request;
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
        // dd($this);
        $get_attributes = Schema::getColumnListing('good_to_knows');

        return [
            'page'         => 'numeric',
            'limit'        => 'numeric',
            'search_query' => 'string',
            'sort_type'    => 'in:desc,asc',
            'sort_by'      => 'in:'.implode(',', $get_attributes).'|nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'sort_type.in' => 'Sort Type can only be "asc" or "desc".',
            'sort_by.in'   => 'The selected sort_by value is invalid. It must be one of the table column names.',
        ];
    }
}
