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
        $rules = [
            'manufacture' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'description_all' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg|max:2048',
            'price' => 'required|decimal:2|min:10',
        ];

        if ($this->isMethod('POST')) {
            $rules['name'] = 'required|string|max:255';
            $rules['units'] = 'required|in:кг,гр,л,мл,шт';
        }

        return $rules;
    }
}
