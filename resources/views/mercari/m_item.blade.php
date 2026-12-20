@extends('layouts.app')

@section('title', '注文管理リスト')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">mercari注文管理</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="font-weight-bold text-dark mb-0">mercari 注文管理リスト</h3>
                <span class="badge badge-secondary badge-pill px-3 py-1 font-weight-normal" style="font-size: 0.85rem;">注文管理</span>
            </div>
        </div>

        <div id="contents">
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
                                <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3 py-1 mr-1" v-on:click="change('D')" style="background-color: #4f46e5; border-color: #4f46e5;">
                                    <i class="mdi mdi-magnify mr-1"></i> 検索
                                </button>
                                <a href="{{ url('/mercariOrder') }}" class="btn btn-outline-secondary btn-sm px-2 py-1">クリア</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- タブ切替ボタン --}}
            <div class="mb-3 d-flex">
                <button type="button" class="btn btn-sm px-3 py-2 mr-2 font-weight-bold shadow-sm" 
                    @click="change('A')" 
                    :class="isActive === 'A' ? 'btn-warning text-dark' : 'btn-white text-muted border'">
                    <i class="mdi mdi-clock-outline mr-1"></i> 未到着
                </button>
                <button type="button" class="btn btn-sm px-3 py-2 mr-2 font-weight-bold shadow-sm" 
                    @click="change('B')" 
                    :class="isActive === 'B' ? 'btn-success text-white' : 'btn-white text-muted border'">
                    <i class="mdi mdi-check-circle-outline mr-1"></i> 到着済み
                </button>
                <button type="button" class="btn btn-sm px-3 py-2 mr-2 font-weight-bold shadow-sm" 
                    @click="change('C')" 
                    :class="isActive === 'C' ? 'btn-danger text-white' : 'btn-white text-muted border'">
                    <i class="mdi mdi-keyboard-return mr-1"></i> 返品
                </button>
                <button type="button" class="btn btn-sm px-3 py-2 font-weight-bold shadow-sm" 
                    @click="change('')" 
                    :class="isActive === '' ? 'btn-primary text-white' : 'btn-white text-muted border'" style="{{ auth()->check() ? '' : '' }}">
                    <i class="mdi mdi-format-list-bulleted mr-1"></i> 全て表示
                </button>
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
                                {{-- 検索結果または通常一覧 --}}
                                @foreach ($searchs as $search)
                                <tr class="border-bottom" v-if="isActive !== 'A' && isActive !== 'B' && isActive !== 'C'">
                                    <td class="py-3 pl-4 font-weight-bold text-secondary">{{ $search->mercari_id }}</td>
                                    <td class="py-3 font-weight-bold text-dark">{{ $search->item_name }}</td>
                                    <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($search->item_price) }}</td>
                                    <td class="py-3 text-muted small">{{ $search->created_at }}</td>
                                    <td class="py-3 text-dark">{{ $search->buyer_name }}</td>
                                    <td class="py-3 text-center">
                                        <span class="badge {{ $search->status == 1 ? 'badge-warning text-dark' : ($search->status == 2 ? 'badge-success text-white' : 'badge-danger text-white') }} px-2 py-1 font-weight-bold">
                                            {{ $search->status == 1 ? '未到着' : ($search->status == 2 ? '到着済み' : '返品') }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach

                                {{-- 未発送一覧 --}}
                                @foreach ($mercaris_mihassou as $mercari_m)
                                <tr class="border-bottom" v-if="isActive === 'A'">
                                    <td class="py-3 pl-4 font-weight-bold text-secondary">{{ $mercari_m->mercari_id }}</td>
                                    <td class="py-3 font-weight-bold text-dark">{{ $mercari_m->item_name }}</td>
                                    <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($mercari_m->item_price) }}</td>
                                    <td class="py-3 text-muted small">{{ $mercari_m->created_at }}</td>
                                    <td class="py-3 text-dark">{{ $mercari_m->buyer_name }}</td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold">未到着</span>
                                    </td>
                                </tr>
                                @endforeach

                                {{-- 発送済一覧 --}}
                                @foreach ($mercaris_hassouzumi as $mercari_z)
                                <tr class="border-bottom" v-if="isActive === 'B'">
                                    <td class="py-3 pl-4 font-weight-bold text-secondary">{{ $mercari_z->mercari_id }}</td>
                                    <td class="py-3 font-weight-bold text-dark">{{ $mercari_z->item_name }}</td>
                                    <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($mercari_z->item_price) }}</td>
                                    <td class="py-3 text-muted small">{{ $mercari_z->created_at }}</td>
                                    <td class="py-3 text-dark">{{ $mercari_z->buyer_name }}</td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-success text-white px-2 py-1 font-weight-bold">到着済み</span>
                                    </td>
                                </tr>
                                @endforeach

                                {{-- 返品一覧 --}}
                                @foreach ($mercaris_henpin as $mercari_h)
                                <tr class="border-bottom" v-if="isActive === 'C'">
                                    <td class="py-3 pl-4 font-weight-bold text-secondary">{{ $mercari_h->mercari_id }}</td>
                                    <td class="py-3 font-weight-bold text-dark">{{ $mercari_h->item_name }}</td>
                                    <td class="py-3 text-right font-weight-bold text-dark">¥{{ number_format($mercari_h->item_price) }}</td>
                                    <td class="py-3 text-muted small">{{ $mercari_h->created_at }}</td>
                                    <td class="py-3 text-dark">{{ $mercari_h->buyer_name }}</td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-danger text-white px-2 py-1 font-weight-bold">返品</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- ページネーション --}}
                <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end align-items-center">
                    <div>
                        <div v-if="isActive !== 'A' && isActive !== 'B' && isActive !== 'C'">
                            {{ $searchs->appends(request()->input())->links() }}
                        </div>
                        <div v-if="isActive === 'A'">
                            {{ $mercaris_mihassou->appends(request()->input())->links() }}
                        </div>
                        <div v-if="isActive === 'B'">
                            {{ $mercaris_hassouzumi->appends(request()->input())->links() }}
                        </div>
                        <div v-if="isActive === 'C'">
                            {{ $mercaris_henpin->appends(request()->input())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const { createApp } = Vue;
    createApp({
        data() {
            return {
                isActive: ''
            }
        },
        mounted() {
            if (sessionStorage.isActive) {
                this.isActive = sessionStorage.isActive;
            }
        },
        methods: {
            change(num) {
                this.isActive = num;
                sessionStorage.setItem('isActive', num);
            }
        }
    }).mount('#contents');
</script>
@endsection
