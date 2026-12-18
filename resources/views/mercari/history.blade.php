@extends('layouts.app')

@section('title', '商品履歴')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/item') }}" class="text-decoration-none text-muted">商品一覧</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">商品履歴</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="font-weight-bold text-dark mb-0">商品変更履歴</h3>
                <span class="badge badge-success px-3 py-2 font-weight-bold" style="font-size: 0.9rem;">
                    現在の残り在庫: {{ number_format($stock->stock ?? 0) }} 個
                </span>
            </div>
        </div>

        {{-- 一覧テーブルカード --}}
        <div class="card border-0 shadow-sm rounded-lg bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase font-weight-bold small text-muted border-bottom">
                            <tr>
                                <th class="py-3 pl-4">ステータス</th>
                                <th class="py-3">サイト名</th>
                                <th class="py-3">商品名</th>
                                <th class="py-3 text-right">価格</th>
                                <th class="py-3 text-center">残り在庫</th>
                                <th class="py-3">日時</th>
                                <th class="py-3 pr-4">操作ユーザー</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($history) && count($history) > 0)
                                @foreach($history as $historys)
                                    <tr class="border-bottom">
                                        <td class="py-3 pl-4">
                                            @php
                                                $statusClass = match((int)$historys->status) {
                                                    0 => 'badge-info',
                                                    1 => 'badge-danger',
                                                    2 => 'badge-primary',
                                                    3 => 'badge-warning text-dark',
                                                    4 => 'badge-success',
                                                    default => 'badge-secondary'
                                                };
                                                $statusText = match((int)$historys->status) {
                                                    0 => '購入',
                                                    1 => '返品',
                                                    2 => '新規登録',
                                                    3 => '編集',
                                                    4 => '在庫数追加',
                                                    default => '削除'
                                                };
                                            @endphp
                                            <span class="badge {{ $statusClass }} px-2 py-1 font-weight-bold">{{ $statusText }}</span>
                                        </td>
                                        <td class="py-3 text-muted">{{ $historys->site_name ?? '-' }}</td>
                                        <td class="py-3 font-weight-bold text-dark">{{ $historys->item_name }}</td>
                                        <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($historys->item_price ?? 0) }}</td>
                                        <td class="py-3 text-center font-weight-bold">{{ number_format($historys->stock ?? 0) }}</td>
                                        <td class="py-3 text-muted small">{{ $historys->created_at }}</td>
                                        <td class="py-3 pr-4 text-dark font-weight-bold">{{ $historys->user_name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="mdi mdi-history mdi-36px d-block mb-2"></i>
                                        変更履歴はありません。
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <a href="{{ url('/item') }}" class="btn btn-outline-secondary btn-sm px-3 font-weight-bold">
                    <i class="mdi mdi-arrow-left mr-1"></i> 商品一覧へ戻る
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
