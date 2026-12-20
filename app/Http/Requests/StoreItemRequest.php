<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'item_name'   => ['required', 'string', 'max:247'], // 255 - 8文字（【123456】）
            'item_price'  => ['required', 'integer', 'min:1', 'max:1000000'],
            'item_stock'  => ['required', 'integer', 'min:0', 'max:10000'],
            'item_detail' => ['nullable', 'string', 'max:2000'],
            'redirect'    => ['nullable', 'boolean'],
        ];
    }
}
