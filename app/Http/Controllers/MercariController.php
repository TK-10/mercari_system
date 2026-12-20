<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddStockRequest;
use App\Http\Requests\SearchItemRequest;
use App\Http\Requests\SearchMercariOrderRequest;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\History;
use App\Models\Item;
use App\Models\MercariOrder;
use App\Models\Sold;
use App\Services\ItemService;
use Illuminate\Http\Request;

class MercariController extends Controller
{
    protected $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->middleware('auth');
        $this->itemService = $itemService;
    }

    // ホーム画面を表示
    public function index()
    {
        return view('mercari/index');
    }

    // 商品情報一覧
    public function itemList(SearchItemRequest $request)
    {
        $filters = array_filter($request->validated(), fn ($v) => filled($v));
        $searchs = Item::query()->search($filters)->paginate(15);

        return view('mercari/item', ['searchs' => $searchs]);
    }

    // 商品履歴
    public function historyList($item_id)
    {
        $history = History::where('item_id', $item_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stock = Item::where('item_id', $item_id)->firstOrFail();

        return view('mercari/history', ['history' => $history, 'stock' => $stock]);
    }

    // 商品詳細
    public function detail($item_id)
    {
        $itemData = Item::where('item_id', $item_id)
            ->where('del_flg', 0)
            ->firstOrFail();

        return view('mercari/detail', ['itemData' => $itemData]);
    }

    // 商品編集画面
    public function editList($item_id)
    {
        $itemData = Item::where('item_id', $item_id)
            ->where('del_flg', 0)
            ->firstOrFail();

        // 登録時に追加された【ID】部分を削る
        $cut = mb_strlen($itemData->item_id) + 2;
        $item_name_tr = mb_substr($itemData->item_name, 0, -$cut);

        return view('mercari/edit', ['itemData' => $itemData, 'item_name_tr' => $item_name_tr]);
    }

    // 商品更新処理
    public function editComplet(UpdateItemRequest $request, $item_id)
    {
        $itemData = $this->itemService->updateItem($item_id, $request->validated());
        $itemUpdate = true;

        return view('mercari/editComplete', ['itemUpdate' => $itemUpdate, 'itemData' => $itemData]);
    }

    // 商品削除処理（POST経由）
    public function delete(Request $request, $item_id)
    {
        $this->itemService->deleteItem($item_id);

        return redirect('/item');
    }

    // 商品在庫数追加画面
    public function stockAdd($item_id)
    {
        $itemData = Item::where('item_id', $item_id)
            ->where('del_flg', 0)
            ->firstOrFail();

        return view('mercari/addStock', ['itemData' => $itemData]);
    }

    // 商品在庫数追加処理
    public function addStockComplet(AddStockRequest $request, $item_id)
    {
        $validated = $request->validated();
        $itemData = $this->itemService->addStock($item_id, (int)$validated['item_stock']);
        $itemUpdate = true;

        return view('mercari/editComplete', ['itemUpdate' => $itemUpdate, 'itemData' => $itemData]);
    }

    // 商品情報登録画面
    public function addItem()
    {
        return view('mercari/addItem');
    }

    // 商品情報登録
    public function addItemInsert(StoreItemRequest $request)
    {
        $validated = $request->validated();
        $itemName = $validated['item_name'];

        // 類似商品チェック（ItemServiceへ移譲）
        $itemBox = $this->itemService->checkSimilarItems($itemName);

        $redirect_ck = $request->input('redirect');

        // もし類似の商品があれば警告でリダイレクト
        if ($redirect_ck == null && isset($itemBox[0])) {
            $redirect = true;
            return redirect('/addItem')->withInput()->with('flash_message', '似ている商品があります')->with('item', $itemBox)->with('redirect', $redirect);
        }

        // 商品登録処理（ItemServiceのトランザクションへ移譲）
        $insert_ck = $this->itemService->createItem($validated);

        return view('mercari/addItem', ['insert_ck' => $insert_ck]);
    }

    // 注文情報画面
    public function orderList()
    {
        return view('mercari/order');
    }

    // メルカリの商品管理リスト
    public function mList(SearchMercariOrderRequest $request)
    {
        // 未発送の検索結果
        $mercaris_mihassou = MercariOrder::where('status', '1')
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'mihassou_page');

        // 発送済みの検索結果
        $mercaris_hassouzumi = MercariOrder::where('status', '2')
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'hassouzumi_page');

        // 返品の検索結果
        $mercaris_henpin = MercariOrder::where('status', '3')
            ->orderBy('created_at', 'asc')
            ->paginate(15, ['*'], 'henpin_page');

        // 検索フィルター適用
        $filters = array_filter($request->validated(), fn ($v) => filled($v));
        $searchs = MercariOrder::query()->search($filters)->paginate(15);

        return view('mercari/m_item', [
            'mercaris_mihassou'   => $mercaris_mihassou,
            'mercaris_hassouzumi' => $mercaris_hassouzumi,
            'mercaris_henpin'     => $mercaris_henpin,
            'searchs'             => $searchs
        ]);
    }

    // チャート表示用
    public function chart()
    {
        $items = Sold::all();

        return view('mercari/chart', compact('items'));
    }
}
