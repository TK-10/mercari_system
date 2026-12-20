@extends('layouts.app')

@section('title', '商品一覧')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                        <li class="breadcrumb-item">商品管理</li>
                        <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">商品一覧</li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center">
                    <h3 class="font-weight-bold text-dark mb-0 mr-3">商品一覧</h3>
                    <span class="badge badge-secondary badge-pill px-3 py-1 font-weight-normal" style="font-size: 0.85rem;">全 {{ $searchs->total() }} 件</span>
                </div>
            </div>
            <div>
                <a href="{{ url('/addItem') }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm px-3 py-2" style="background-color: #4f46e5; border-color: #4f46e5;">
                    <i class="mdi mdi-plus mr-1"></i> 新規商品登録
                </a>
            </div>
        </div>

        {{-- 検索フィルターカード --}}
        <div class="card border-0 shadow-sm rounded-lg mb-4 bg-white">
            <div class="card-body p-4">
                <form action="{{ url('/item') }}" method="GET" autocomplete="off">
                    <div class="row align-items-end">
                        <div class="col-xl-2 col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <label class="small font-weight-bold text-muted mb-1">商品ID</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0"><i class="mdi mdi-magnify text-muted"></i></span>
                                </div>
                                <input type="text" name="item_id" value="{{ request('item_id') }}" class="form-control border-left-0 pl-0" placeholder="例: 184525">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="small font-weight-bold text-muted mb-1">商品名</label>
                            <input type="text" name="item_name" value="{{ request('item_name') }}" class="form-control form-control-sm" placeholder="商品名を入力">
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 mb-3 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">商品価格</label>
                            <input type="text" name="item_price" value="{{ request('item_price') }}" class="form-control form-control-sm" placeholder="価格 (例: 1200)">
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 mb-3 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">在庫数</label>
                            <input type="text" name="item_stock" value="{{ request('item_stock') }}" class="form-control form-control-sm" placeholder="在庫数">
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-12 text-md-right text-left d-flex align-items-end justify-content-md-end">
                            <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3 py-1 mr-2" style="background-color: #4f46e5; border-color: #4f46e5; height: 31px;">
                                <i class="mdi mdi-magnify mr-1"></i> 検索
                            </button>
                            <a href="{{ url('/item') }}" class="btn btn-outline-secondary btn-sm px-3 py-1 text-nowrap" style="height: 31px; display: inline-flex; align-items: center;" title="条件クリア">
                                条件クリア
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- 一覧テーブルカード --}}
        <div class="card border-0 shadow-sm rounded-lg bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase font-weight-bold small text-muted border-bottom">
                            <tr>
                                <th class="py-3 pl-4" style="width: 80px;">ID</th>
                                <th class="py-3">商品名</th>
                                <th class="py-3 text-right" style="width: 130px;">価格</th>
                                <th class="py-3 text-center" style="width: 100px;">在庫数</th>
                                <th class="py-3 text-center" style="width: 260px;">操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($searchs as $search)
                                <tr class="border-bottom">
                                    <td class="py-3 pl-4 font-weight-bold text-secondary">{{ $search->id }}</td>
                                    <td class="py-3 font-weight-bold text-dark">{{ $search->item_name }}</td>
                                    <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($search->item_price) }}</td>
                                    <td class="py-3 text-center">
                                        <span class="badge {{ $search->stock > 0 ? 'badge-light text-success border-success' : 'badge-danger' }} px-2 py-1">
                                            {{ $search->stock }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ url('/history', $search->item_id ?? $search->id) }}" class="btn btn-outline-secondary btn-xs px-2 py-1 mr-1 small" title="履歴">
                                                <i class="mdi mdi-history"></i> 履歴
                                            </a>
                                            <a href="{{ url('/detail', $search->item_id ?? $search->id) }}" class="btn btn-outline-info btn-xs px-2 py-1 mr-1 small" title="詳細">
                                                <i class="mdi mdi-eye-outline"></i> 詳細
                                            </a>
                                            <a href="{{ url('/edit', $search->item_id ?? $search->id) }}" class="btn btn-outline-primary btn-xs px-2 py-1 mr-1 small" title="編集">
                                                <i class="mdi mdi-pencil-outline"></i> 編集
                                            </a>
                                            <a href="{{ url('/stockAdd', $search->item_id ?? $search->id) }}" class="btn btn-outline-success btn-xs px-2 py-1 mr-1 small" title="数量追加">
                                                <i class="mdi mdi-plus"></i> 追加
                                            </a>
                                            <form action="{{ route('item.delete', $search->item_id ?? $search->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('商品「{{ $search->item_name }}」を削除しますか？');">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-xs px-2 py-1 small" title="削除">
                                                    <i class="mdi mdi-delete-outline"></i> 削除
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="mdi mdi-alert-circle-outline mdi-36px d-block mb-2"></i>
                                        該当する商品は見つかりませんでした。
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- ページネーション --}}
            @if ($searchs->hasPages())
                <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        全 {{ $searchs->lastPage() }} ページ中（{{ $searchs->firstItem() ?? 0 }}〜{{ $searchs->lastItem() ?? 0 }}件 / 全 {{ $searchs->total() }}件）
                    </div>
                    <div>
                        {{ $searchs->appends(request()->input())->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
