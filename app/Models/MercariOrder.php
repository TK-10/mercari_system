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
        if (!empty($filters['item_id'])) {
            $query->where('mercari_id', $filters['item_id']);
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

        if (!empty($filters['buyer_name'])) {
            $value = $filters['buyer_name'];
            $escaped = self::escapeLike($value);
            if ($query->getConnection()->getDriverName() === 'sqlite') {
                $query->whereRaw("buyer_name LIKE ? ESCAPE '\\'", ['%'.$escaped.'%']);
            } else {
                $query->where('buyer_name', 'LIKE', '%'.$escaped.'%');
            }
        }

        if (!empty($filters['buy_date'])) {
            $buyDateFormatted = date('Y-m-d', strtotime($filters['buy_date']));
            $query->whereDate('created_at', $buyDateFormatted);
        }

        return $query;
    }
}
