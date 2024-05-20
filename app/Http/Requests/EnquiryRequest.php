<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnquiryRequest extends FormRequest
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
            'interest_id'       => 'required|exists:interests,id',
            'interest_desc'     => 'required|string',
            'required_id'       => 'nullable|exists:requireds,id',
            'main_categorie_id' => 'nullable|exists:main_categories,id',
            'detail'            => 'required|string',
            'name'              => 'required|string|max:255',
            'position_id'       => 'nullable|exists:positions,id',
            'phone'             => 'required|string|max:20',
            'email'             => 'required|email|max:255',
            'company_name'      => 'required|string|max:255',
            'attachment'        => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'interest_id.required'     => 'Interest is required.',
            'interest_id.exists'       => 'Selected interest does not exist.',
            'interest_desc.required'   => 'Please let us understand more about your enquiries.',
            'interest_desc.string'     => 'Interest description must be a string.',
            'required_id.exists'       => 'Selected required ID does not exist.',
            'main_categorie_id.exists' => 'Selected main category ID does not exist.',
            'detail.required'          => 'Please provide details or specific needs.',
            'detail.string'            => 'Details must be a string.',
            'name.required'            => 'Name is required.',
            'name.string'              => 'Name must be a string.',
            'name.max'                 => 'Name may not be greater than 255 characters.',
            'position_id.exists'       => 'Selected position ID does not exist.',
            'phone.required'           => 'Phone number is required.',
            'phone.string'             => 'Phone number must be a string.',
            'phone.max'                => 'Phone number may not be greater than 20 characters.',
            'email.required'           => 'Email is required.',
            'email.email'              => 'Email must be a valid email address.',
            'email.max'                => 'Email may not be greater than 255 characters.',
            'company_name.required'    => 'Company name is required.',
            'company_name.string'      => 'Company name must be a string.',
            'company_name.max'         => 'Company name may not be greater than 255 characters.',
            'attachment.string'        => 'Attachment must be a string.',
            'attachment.max'           => 'Attachment may not be greater than 255 characters.',
        ];
    }
}
