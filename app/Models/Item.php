<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'item_id',
        'item_name',
        'item_price',
        'stock',
        'detail',
        'del_flg',
    ];

    public function histories()
    {
        return $this->hasMany(History::class, 'item_id', 'item_id');
    }

    public function solds()
    {
        return $this->hasMany(Sold::class, 'item_id', 'item_id');
    }
}
