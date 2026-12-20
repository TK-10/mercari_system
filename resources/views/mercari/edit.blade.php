@extends('layouts.app')

@section('title', '商品編集')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/item') }}" class="text-decoration-none text-muted">商品一覧</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">商品編集</li>
                </ol>
            </nav>
            <h3 class="font-weight-bold text-dark mb-0">商品情報の編集</h3>
        </div>

        {{-- バリデーション エラー文 --}}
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
                            <form class="forms-sample" action="{{ url('/edit/' . ($itemData->item_id ?? $itemData->id)) }}" method="POST" autocomplete="off">
                                @csrf

                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-muted mb-1">商品ID</label>
                                    <input type="text" class="form-control bg-light" value="{{ $itemData->id }}" disabled>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-muted mb-1">商品名 <span class="text-danger">*</span></label>
                                    <input type="text" name="item_name" class="form-control font-weight-bold" value="{{ $item_name_tr }}" placeholder="商品名を入力">
                                    <small class="form-text text-muted">※登録時に自動付与されるIDタグはシステムにより自動管理されます。</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="small font-weight-bold text-muted mb-1">商品価格 (円) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">¥</span>
                                            </div>
                                            <input type="text" name="item_price" class="form-control border-left-0 pl-0" value="{{ $itemData->item_price }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <label class="small font-weight-bold text-muted mb-1">在庫数 <span class="text-danger">*</span></label>
                                        <input type="text" name="item_stock" class="form-control" value="{{ $itemData->stock }}">
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="small font-weight-bold text-muted mb-1">商品説明・詳細</label>
                                    <textarea name="item_detail" class="form-control" rows="4">{{ $itemData->detail }}</textarea>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <a href="{{ url('/detail', $itemData->item_id ?? $itemData->id) }}" class="text-secondary small font-weight-bold text-decoration-none">
                                        <i class="mdi mdi-arrow-left mr-1"></i> 詳細に戻る
                                    </a>
                                    <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2 shadow-sm" style="background-color: #4f46e5; border-color: #4f46e5;">
                                        <i class="mdi mdi-check mr-1"></i> 更新を保存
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
@endsection