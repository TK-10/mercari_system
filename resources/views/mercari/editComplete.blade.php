@extends('layouts.app')

@section('title', '商品更新確認')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/item') }}" class="text-decoration-none text-muted">商品一覧</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">更新完了</li>
                </ol>
            </nav>
            <h3 class="font-weight-bold text-dark mb-0">商品更新・追加確認</h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10 grid-margin stretch-card">
                <div class="card border-0 shadow-sm rounded-lg bg-white">
                    <div class="card-body p-4 p-md-5">
                        
                        {{-- 更新成功アラート --}}
                        @if(isset($itemUpdate))
                            <div class="alert alert-success border-0 rounded-lg shadow-sm mb-4 d-flex align-items-center">
                                <i class="mdi mdi-check-circle-outline mdi-24px mr-2"></i>
                                <div><strong>成功:</strong> 商品情報を正常に更新（または在庫追加）しました。</div>
                            </div>
                        @endif

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="bg-light text-uppercase font-weight-bold small text-muted">
                                    <tr>
                                        <th class="py-3 text-center" style="width: 100px;">ID</th>
                                        <th class="py-3">商品名</th>
                                        <th class="py-3 text-right" style="width: 130px;">価格</th>
                                        <th class="py-3 text-center" style="width: 100px;">在庫数</th>
                                        <th class="py-3">詳細</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($itemData))
                                    <tr class="border-bottom">
                                        <td class="py-3 text-center font-weight-bold text-secondary">{{ $itemData->id }}</td>
                                        <td class="py-3 font-weight-bold text-dark">{{ $itemData->item_name }}</td>
                                        <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($itemData->item_price) }}</td>
                                        <td class="py-3 text-center font-weight-bold text-success">{{ number_format($itemData->stock) }}</td>
                                        <td class="py-3 text-muted">{{ $itemData->detail ?? 'なし' }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ url('/item') }}" class="btn btn-outline-secondary btn-sm px-3 font-weight-bold">
                                <i class="mdi mdi-arrow-left mr-1"></i> 商品一覧へ戻る
                            </a>
                            @if(isset($itemData))
                                <a href="{{ url('/detail', $itemData->item_id ?? $itemData->id) }}" class="btn btn-primary btn-sm px-3 font-weight-bold" style="background-color: #4f46e5; border-color: #4f46e5;">
                                    <i class="mdi mdi-eye-outline mr-1"></i> 詳細を確認する
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
