<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchMercariOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $value = $this->input('item_id');
        if (is_string($value)) {
            $this->merge([
                'item_id' => mb_convert_kana($value, 'n'),
            ]);
        }
    }

    public function rules()
    {
        return [
            'item_id'    => ['nullable', 'string', 'max:50'],
            'item_name'  => ['nullable', 'string', 'max:255'],
            'buyer_name' => ['nullable', 'string', 'max:255'],
            'buy_date'   => ['nullable', 'date'],
        ];
    }
}
