<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MercariOrder extends Model
{
    protected $table = 'mercari_orders';

    protected $fillable = [
        'mercari_id',
        'item_name',
        'item_price',
        'buyer_name',
        'status',
    ];
}
