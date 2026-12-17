<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchItemRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $input = [];
        foreach (['item_id', 'item_price', 'item_stock'] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $input[$field] = mb_convert_kana($value, 'n');
            }
        }
        if (!empty($input)) {
            $this->merge($input);
        }
    }

    public function rules()
    {
        return [
            'item_id'    => ['nullable', 'string', 'max:50'],
            'item_name'  => ['nullable', 'string', 'max:255'],
            'item_price' => ['nullable', 'integer', 'min:0'],
            'item_stock' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
