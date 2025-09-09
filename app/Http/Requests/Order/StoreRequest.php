<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           'order_number' => 'required|unique:orders,order_number',
           'total_amount' => 'required|numeric',
           'tags_ids' => 'sometimes',
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Поле :attribute обязательно к заполнению',
            '*.unique' => 'Поле :attribute должно быть уникальным',
            '*.numeric' => 'Поле :attribute должно быть числом',
        ];
    }
}
