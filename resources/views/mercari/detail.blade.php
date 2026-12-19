@extends('layouts.app')

@section('title', '商品詳細')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/item') }}" class="text-decoration-none text-muted">商品一覧</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">商品詳細</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="font-weight-bold text-dark mb-0">商品詳細情報</h3>
                <div>
                    @if(isset($itemData))
                        <a href="{{ url('/edit', $itemData->item_id ?? $itemData->id) }}" class="btn btn-primary btn-sm font-weight-bold px-3 py-2 mr-1" style="background-color: #4f46e5; border-color: #4f46e5;">
                            <i class="mdi mdi-pencil-outline mr-1"></i> 編集
                        </a>
                        <a href="{{ url('/history', $itemData->item_id ?? $itemData->id) }}" class="btn btn-outline-secondary btn-sm font-weight-bold px-3 py-2">
                            <i class="mdi mdi-history mr-1"></i> 履歴
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- バリデーションエラー --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-lg shadow-sm mb-4">
                <ul class="mb-0 pl-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-xl-12 grid-margin stretch-card">
                <div class="card border-0 shadow-sm rounded-lg bg-white">
                    <div class="card-body p-4 p-md-5">
                        @if(isset($itemData))
                            <div class="row mb-4 pb-3 border-bottom align-items-center">
                                <div class="col-md-3 text-muted small font-weight-bold">商品ID</div>
                                <div class="col-md-9 font-weight-bold text-dark">{{ $itemData->id }} (内部ID: {{ $itemData->item_id ?? '-' }})</div>
                            </div>
                            <div class="row mb-4 pb-3 border-bottom align-items-center">
                                <div class="col-md-3 text-muted small font-weight-bold">商品名</div>
                                <div class="col-md-9 font-weight-bold text-dark" style="font-size: 1.1rem;">{{ $itemData->item_name }}</div>
                            </div>
                            <div class="row mb-4 pb-3 border-bottom align-items-center">
                                <div class="col-md-3 text-muted small font-weight-bold">価格</div>
                                <div class="col-md-9 font-weight-bold text-dark text-success" style="font-size: 1.1rem;">¥{{ number_format($itemData->item_price) }}</div>
                            </div>
                            <div class="row mb-4 pb-3 border-bottom align-items-center">
                                <div class="col-md-3 text-muted small font-weight-bold">在庫数</div>
                                <div class="col-md-9">
                                    <span class="badge {{ $itemData->stock > 0 ? 'badge-light text-success border-success' : 'badge-danger' }} px-3 py-1 font-weight-bold" style="font-size: 0.9rem;">
                                        {{ number_format($itemData->stock) }} 個
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-4 align-items-start">
                                <div class="col-md-3 text-muted small font-weight-bold pt-1">商品説明・詳細</div>
                                <div class="col-md-9 text-dark" style="white-space: pre-wrap; line-height: 1.6;">{{ $itemData->detail ?? '詳細情報はありません。' }}</div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <a href="{{ url('/item') }}" class="btn btn-outline-secondary btn-sm px-3 font-weight-bold">
                                    <i class="mdi mdi-arrow-left mr-1"></i> 商品一覧へ戻る
                                </a>
                                <a href="{{ url('/stockAdd', $itemData->item_id ?? $itemData->id) }}" class="btn btn-success btn-sm px-3 font-weight-bold">
                                    <i class="mdi mdi-plus mr-1"></i> 在庫を追加
                                </a>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                対象の商品データが見つかりませんでした。
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
