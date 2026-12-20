@extends('layouts.app')

@section('title', '在庫数量追加')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light" id="contents">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/item') }}" class="text-decoration-none text-muted">商品一覧</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">在庫追加</li>
                </ol>
            </nav>
            <h3 class="font-weight-bold text-dark mb-0">在庫数の追加</h3>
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

        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10 grid-margin stretch-card">
                <div class="card border-0 shadow-sm rounded-lg bg-white">
                    <div class="card-body p-4 p-md-5">
                        @if(isset($itemData))
                            <form class="forms-sample" action="{{ url('/stockAdd/' . ($itemData->item_id ?? $itemData->id)) }}" method="POST" autocomplete="off">
                                @csrf

                                <div class="row mb-4 pb-3 border-bottom">
                                    <div class="col-md-4 text-muted small font-weight-bold">商品ID</div>
                                    <div class="col-md-8 font-weight-bold text-dark">{{ $itemData->id }}</div>
                                </div>
                                <div class="row mb-4 pb-3 border-bottom">
                                    <div class="col-md-4 text-muted small font-weight-bold">商品名</div>
                                    <div class="col-md-8 font-weight-bold text-dark">{{ $itemData->item_name }}</div>
                                </div>
                                <div class="row mb-4 pb-3 border-bottom align-items-center">
                                    <div class="col-md-4 text-muted small font-weight-bold">現在の在庫数</div>
                                    <div class="col-md-8 font-weight-bold text-success" style="font-size: 1.1rem;">{{ number_format($itemData->stock) }} 個</div>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="small font-weight-bold text-muted mb-1">追加する数量 <span class="text-danger">*</span></label>
                                    <input 
                                        type="number" 
                                        class="form-control" 
                                        placeholder="追加する個数を入力" 
                                        name="item_stock" 
                                        v-model.number="addStock"
                                        min="1"
                                        max="10000"
                                    >
                                    <small class="form-text text-muted">※1回あたりの追加上限および合計10,000個までの制限があります。</small>
                                </div>

                                <div class="row mb-4 p-3 bg-light rounded align-items-center">
                                    <div class="col-md-4 text-muted small font-weight-bold">追加後のトータル数</div>
                                    <div class="col-md-8 font-weight-bold text-primary" style="font-size: 1.2rem;">
                                        <span v-text="sum"></span> 個
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <a href="{{ url('/item') }}" class="text-secondary small font-weight-bold text-decoration-none">
                                        <i class="mdi mdi-arrow-left mr-1"></i> 商品一覧へ戻る
                                    </a>
                                    <button type="submit" class="btn btn-success font-weight-bold px-4 py-2 shadow-sm">
                                        <i class="mdi mdi-plus mr-1"></i> 在庫を追加する
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Vue.js初期データ設定 --}}
<script>
    window.initialStockData = @json($itemData->stock ?? 0);
</script>
<script src="{{ asset('js/app.js') }}" defer></script>
@endsection
