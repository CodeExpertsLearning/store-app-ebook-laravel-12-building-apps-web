<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'name'           => 'required',
            'description'    => 'nullable|min:20',
            'body'           => 'required',
            'price'          => 'required',
            'in_stock'       => 'required',
            'is_active'      => 'required',
            'slug'           => 'required',
            'categories'     => 'required'
        ];
    }

    public function messages()
    {
        return [
            'required' => 'This field is required',
            'min'      => 'Your description must be at least :min characters'
        ];
    }
}
