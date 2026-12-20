@extends('layouts.app')

@section('title', 'ホーム')

@section('content')

{{-- partial --}}
<div class="main-panel">
    <div class="content-wrapper bg-light">
        <div class="page-header mb-4">
            <h3 class="page-title text-dark font-weight-bold">ホームテストテスト2２２２</h3>
        </div>

        <div class="container-fluid px-0">
            <div class="row">

                {{-- 商品情報 --}}
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <a href="{{ url('/item') }}" class="card-link text-decoration-none h-100 d-block">
                        <div class="card border-0 shadow-sm rounded-lg h-100 bg-white card-hover">
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px; background-color: rgba(111, 66, 193, 0.1);">
                                            <i class="mdi mdi-magnify" style="font-size: 24px; color: #6f42c1;"></i>
                                        </div>
                                        <div>
                                            <span class="badge badge-pill badge-light font-weight-bold px-2 py-1" style="background-color: rgba(111, 66, 193, 0.1); color: #6f42c1; font-size: 0.75rem;">商品情報</span>
                                        </div>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 1.1rem;">商品データの閲覧・検索</h5>
                                    <p class="text-muted small mb-4">登録商品の検索・在庫確認</p>
                                </div>
                                <div>
                                    <span class="font-weight-bold d-flex align-items-center" style="color: #6f42c1; font-size: 0.9rem;">
                                        詳細を見る <i class="mdi mdi-arrow-right ml-1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- 商品登録 --}}
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <a href="{{ url('/addItem') }}" class="card-link text-decoration-none h-100 d-block">
                        <div class="card border-0 shadow-sm rounded-lg h-100 bg-white card-hover">
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px; background-color: rgba(253, 126, 20, 0.1);">
                                            <i class="mdi mdi-plus-box-outline" style="font-size: 24px; color: #fd7e14;"></i>
                                        </div>
                                        <div>
                                            <span class="badge badge-pill badge-light font-weight-bold px-2 py-1" style="background-color: rgba(253, 126, 20, 0.1); color: #fd7e14; font-size: 0.75rem;">商品登録</span>
                                        </div>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 1.1rem;">新規商品の追加・登録</h5>
                                    <p class="text-muted small mb-4">新しい商品データの追加・出品</p>
                                </div>
                                <div>
                                    <span class="font-weight-bold d-flex align-items-center" style="color: #fd7e14; font-size: 0.9rem;">
                                        登録画面へ <i class="mdi mdi-arrow-right ml-1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- mercari 注文管理情報 --}}
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <a href="{{ url('/mercariOrder') }}" class="card-link text-decoration-none h-100 d-block">
                        <div class="card border-0 shadow-sm rounded-lg h-100 bg-white card-hover">
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px; background-color: rgba(40, 167, 69, 0.1);">
                                            <i class="mdi mdi-shopping" style="font-size: 24px; color: #28a745;"></i>
                                        </div>
                                        <div>
                                            <span class="badge badge-pill badge-light font-weight-bold px-2 py-1" style="background-color: rgba(40, 167, 69, 0.1); color: #28a745; font-size: 0.75rem;">mercari注文</span>
                                        </div>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 1.1rem;">注文・発送状況の管理</h5>
                                    <p class="text-muted small mb-3">売上・発送ステータスの確認</p>
                                </div>
                                <div>
                                    <span class="font-weight-bold d-flex align-items-center" style="color: #28a745; font-size: 0.9rem;">
                                        一覧を見る <i class="mdi mdi-arrow-right ml-1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- 月別売上チャート --}}
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <a href="{{ url('/chart') }}" class="card-link text-decoration-none h-100 d-block">
                        <div class="card border-0 shadow-sm rounded-lg h-100 bg-white card-hover">
                            <div class="card-body d-flex flex-column justify-content-between p-4">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px; background-color: rgba(23, 162, 184, 0.1);">
                                            <i class="mdi mdi-chart-areaspline" style="font-size: 24px; color: #17a2b8;"></i>
                                        </div>
                                        <div>
                                            <span class="badge badge-pill badge-light font-weight-bold px-2 py-1" style="background-color: rgba(23, 162, 184, 0.1); color: #17a2b8; font-size: 0.75rem;">売上チャート</span>
                                        </div>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 1.1rem;">月別売上の視覚化</h5>
                                    <p class="text-muted small mb-4">今月の売上・推移グラフ</p>
                                </div>
                                <div>
                                    <span class="font-weight-bold d-flex align-items-center" style="color: #17a2b8; font-size: 0.9rem;">
                                        グラフを見る <i class="mdi mdi-arrow-right ml-1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div> {{-- /.row --}}
        </div> {{-- /.container-fluid --}}
    </div>
</div>

<style>
.card-hover {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card-hover:hover {
    transform: translateY(-3px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important;
}
.card-link:hover {
    color: inherit;
}
</style>
@endsection
