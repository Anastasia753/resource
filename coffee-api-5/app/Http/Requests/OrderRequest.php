<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'client_id' => 'required|exists:clients,id'
        ];

        if ($this->isMethod('POST') || $this->input('status') === 'Новый') {
            $rules['items'] = 'required|array|min:1';
            $rules['items.*.product_id'] = 'required|exists:products,id';
            $rules['items.*.count'] = 'required|numeric|min:1';
            $rules['items.*.discount'] = 'required|numeric|min:0|max:100';
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['status'] = 'required|in:Новый,Отгрузка,Доставка,Выдан,Отменен';
        }

        return $rules;
    }
}
