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

    /**
     * LIKE検索用のワイルドカード文字をエスケープ
     */
    private static function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }

    /**
     * 検索ローカルスコープ
     */
    public function scopeSearch($query, array $filters)
    {
        $query->where('del_flg', 0);

        if (!empty($filters['item_id'])) {
            $query->where('item_id', $filters['item_id']);
        }

        if (!empty($filters['item_name'])) {
            $value = $filters['item_name'];
            $escaped = self::escapeLike($value);
            if ($query->getConnection()->getDriverName() === 'sqlite') {
                $query->whereRaw("item_name LIKE ? ESCAPE '\\'", ['%'.$escaped.'%']);
            } else {
                $query->where('item_name', 'LIKE', '%'.$escaped.'%');
            }
        }

        if (isset($filters['item_price']) && $filters['item_price'] !== '') {
            $query->where('item_price', $filters['item_price']);
        }

        if (isset($filters['item_stock']) && $filters['item_stock'] !== '') {
            $query->where('stock', $filters['item_stock']);
        }

        return $query;
    }
}
