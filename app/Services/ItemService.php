<?php

namespace App\Services;

use App\Models\History;
use App\Models\Item;
use App\Models\Sold;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ItemService
{
    /**
     * LIKE検索用のワイルドカード文字をエスケープ
     */
    private function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }

    /**
     * 類似商品チェック処理
     */
    public function checkSimilarItems(string $itemName): array
    {
        $query = Item::query()->where('del_flg', 0);
        if (!empty($itemName)) {
            $escaped = $this->escapeLike($itemName);
            if ($query->getConnection()->getDriverName() === 'sqlite') {
                $query->whereRaw("item_name LIKE ? ESCAPE '\\'", ['%'.$escaped.'%']);
            } else {
                $query->where('item_name', 'LIKE', '%'.$escaped.'%');
            }
        }
        $searchs = $query->limit(50)->get(['item_name']);

        $itemBox = [];
        foreach ($searchs as $item) {
            similar_text($itemName, $item->item_name, $result);
            if ($result > 60) {
                $itemBox[] = $item->item_name;
            }
        }

        return $itemBox;
    }

    /**
     * 商品の新規登録処理（Item, History, Soldの同時作成）
     */
    public function createItem(array $data)
    {
        return DB::transaction(function () use ($data) {
            $itemName = $data['item_name'];
            $itemPrice = $data['item_price'];
            $itemStock = $data['item_stock'];
            $itemDetail = $data['item_detail'] ?? null;

            // 暗号学的に安全な乱数で重複のないユニークIDを生成
            do {
                $uniqueId = random_int(100000, 999999);
            } while (Item::where('item_id', $uniqueId)->exists());

            $fullName = $itemName . '【' . $uniqueId . '】';

            // Item作成
            $item = Item::create([
                'item_id'    => $uniqueId,
                'item_name'  => $fullName,
                'item_price' => $itemPrice,
                'stock'      => $itemStock,
                'detail'     => $itemDetail,
                'del_flg'    => 0,
            ]);

            // 履歴作成
            History::create([
                'item_id'    => $uniqueId,
                'item_name'  => $fullName,
                'item_price' => $itemPrice,
                'status'     => 2, // 2: 登録
                'stock'      => $itemStock,
                'user_name'  => Auth::user()->name ?? 'System',
            ]);

            // 売上テーブル作成
            Sold::create([
                'item_id'    => $uniqueId,
                'item_name'  => $itemName,
                'sold_count' => 0,
            ]);

            return $item;
        });
    }

    /**
     * 商品の更新処理
     */
    public function updateItem(string $itemId, array $data)
    {
        return DB::transaction(function () use ($itemId, $data) {
            $item = Item::where('item_id', $itemId)->where('del_flg', 0)->firstOrFail();

            $targetItemId = $item->item_id;
            $fullName = $data['item_name'] . '【' . $targetItemId . '】';

            $item->update([
                'item_name'  => $fullName,
                'item_price' => $data['item_price'],
                'stock'      => $data['item_stock'],
                'detail'     => $data['item_detail'] ?? null,
            ]);

            $updatedItem = $item->fresh();

            // 履歴作成
            History::create([
                'item_id'    => $targetItemId,
                'item_name'  => $fullName,
                'item_price' => $data['item_price'],
                'status'     => 3, // 3: 編集
                'stock'      => $data['item_stock'],
                'user_name'  => Auth::user()->name ?? 'System',
            ]);

            return $updatedItem;
        });
    }

    /**
     * 在庫数の追加処理
     */
    public function addStock(string $itemId, int $stockToAdd)
    {
        return DB::transaction(function () use ($itemId, $stockToAdd) {
            $itemData = Item::where('item_id', $itemId)->where('del_flg', 0)->firstOrFail();

            $itemData->increment('stock', $stockToAdd);
            $itemData->refresh();

            $targetItemId = $itemData->item_id;

            // 履歴作成
            History::create([
                'item_id'    => $targetItemId,
                'item_name'  => $itemData->item_name,
                'item_price' => $itemData->item_price,
                'status'     => 4, // 4: 在庫数追加
                'stock'      => $itemData->stock,
                'user_name'  => Auth::user()->name ?? 'System',
            ]);

            return $itemData;
        });
    }

    /**
     * 商品の論理削除処理
     */
    public function deleteItem(string $itemId)
    {
        return DB::transaction(function () use ($itemId) {
            $item = Item::where('item_id', $itemId)->where('del_flg', 0)->firstOrFail();

            $targetItemId = $item->item_id;

            $item->update([
                'del_flg' => 1,
            ]);

            // 履歴作成
            History::create([
                'item_id'    => $targetItemId,
                'item_name'  => $item->item_name,
                'item_price' => $item->item_price,
                'status'     => 5, // 5: 削除
                'stock'      => $item->stock,
                'user_name'  => Auth::user()->name ?? 'System',
            ]);

            return true;
        });
    }
}
