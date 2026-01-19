<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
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
        $client = $this->route('client');
        return [
            'name' => 'required|string|max:255|regex:/^\S+\s+\S+(\s+\S+)?$/u',
            'email' => [
                'required',
                'email',
                Rule::unique('clients', 'email')->ignore($client)
            ],
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'remark' => 'nullable|string|max:255',
        ];
    }
}
