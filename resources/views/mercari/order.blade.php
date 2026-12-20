@extends('layouts.app')

@section('title', '注文一覧')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">注文情報</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="font-weight-bold text-dark mb-0">注文管理リスト</h3>
                <span class="badge badge-secondary badge-pill px-3 py-1 font-weight-normal" style="font-size: 0.85rem;">全件管理</span>
            </div>
        </div>

        {{-- 検索フィルターカード --}}
        <div class="card border-0 shadow-sm rounded-lg mb-4 bg-white">
            <div class="card-body p-4">
                <form action="{{ url('/mercariOrder') }}" method="GET" autocomplete="off">
                    <div class="row align-items-end">
                        <div class="col-xl-3 col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="small font-weight-bold text-muted mb-1">商品ID</label>
                            <input type="text" name="item_id" value="{{ request('item_id') }}" class="form-control form-control-sm" placeholder="商品ID">
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="small font-weight-bold text-muted mb-1">商品名</label>
                            <input type="text" name="item_name" value="{{ request('item_name') }}" class="form-control form-control-sm" placeholder="商品名">
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 mb-3 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">購入者名</label>
                            <input type="text" name="buyer_name" value="{{ request('buyer_name') }}" class="form-control form-control-sm" placeholder="購入者名">
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 text-md-right text-left">
                            <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3 py-1 mr-1" style="background-color: #4f46e5; border-color: #4f46e5;">
                                <i class="mdi mdi-magnify mr-1"></i> 検索
                            </button>
                            <a href="{{ url('/mercariOrder') }}" class="btn btn-outline-secondary btn-sm px-2 py-1">クリア</a>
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
                                <th class="py-3 pl-4">商品ID</th>
                                <th class="py-3">商品名</th>
                                <th class="py-3 text-right">価格</th>
                                <th class="py-3">購入日</th>
                                <th class="py-3">購入者名</th>
                                <th class="py-3 text-center">処理区分</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($searchs as $search)
                                <tr class="border-bottom">
                                    <td class="py-3 pl-4 font-weight-bold text-secondary">{{ $search->mercari_id }}</td>
                                    <td class="py-3 font-weight-bold text-dark">{{ $search->item_name }}</td>
                                    <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($search->item_price) }}</td>
                                    <td class="py-3 text-muted small">{{ $search->created_at }}</td>
                                    <td class="py-3 text-dark">{{ $search->buyer_name }}</td>
                                    <td class="py-3 text-center">
                                        @php
                                            $statusClass = $search->status == 1 ? 'badge-warning text-dark' : ($search->status == 2 ? 'badge-success text-white' : 'badge-danger text-white');
                                            $statusText = $search->status == 1 ? '未到着' : ($search->status == 2 ? '到着済み' : '返品');
                                        @endphp
                                        <span class="badge {{ $statusClass }} px-2 py-1 font-weight-bold">{{ $statusText }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="mdi mdi-alert-circle-outline mdi-36px d-block mb-2"></i>
                                        注文データは見つかりませんでした。
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($searchs->hasPages())
                <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <div class="small text-muted">全 {{ $searchs->total() }} 件</div>
                    <div>{{ $searchs->appends(request()->input())->links() }}</div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection