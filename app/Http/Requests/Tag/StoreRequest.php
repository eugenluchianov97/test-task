<?php

namespace App\Http\Requests\Tag;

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
           'name' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название тега обязательно к заполнению!'
        ];
    }
}
