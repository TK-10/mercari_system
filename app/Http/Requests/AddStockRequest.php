<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddStockRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'item_stock' => ['required', 'integer', 'min:1', 'max:10000'], // min:1 に指定
        ];
    }
}
