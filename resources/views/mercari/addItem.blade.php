@extends('layouts.app')

@section('title', '商品登録')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/item') }}" class="text-decoration-none text-muted">商品一覧</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">商品登録</li>
                </ol>
            </nav>
            <h3 class="font-weight-bold text-dark mb-0">新規商品登録</h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10 grid-margin stretch-card">
                <div class="card border-0 shadow-sm rounded-lg bg-white">
                    <div class="card-body p-4 p-md-5">
                        
                        {{-- バリデーションエラー --}}
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-lg shadow-sm mb-4">
                                <div class="font-weight-bold mb-1"><i class="mdi mdi-alert-circle-outline mr-1"></i> 入力内容にエラーがあります</div>
                                <ul class="mb-0 pl-3 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- 登録完了メッセージ --}}
                        @if(isset($insert_ck))
                            <div class="alert alert-success border-0 rounded-lg shadow-sm mb-4 d-flex align-items-center justify-content-between">
                                <div><i class="mdi mdi-check-circle-outline mr-1"></i> 商品を正常に登録しました。</div>
                                <a href="{{ url('/item') }}" class="btn btn-sm btn-success font-weight-bold">商品一覧へ</a>
                            </div>
                        @endif

                        <form class="forms-sample" action="{{ url('/addComplet') }}" method="POST" autocomplete="off">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-muted mb-1">商品名 <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" class="form-control" value="{{ old('item_name') }}" placeholder="例: スマートフォンケース">
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label class="small font-weight-bold text-muted mb-1">商品価格 (円) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0">¥</span>
                                        </div>
                                        <input type="text" name="item_price" class="form-control border-left-0 pl-0" value="{{ old('item_price') }}" placeholder="1200">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="small font-weight-bold text-muted mb-1">初期在庫数 <span class="text-danger">*</span></label>
                                    <input type="text" name="item_stock" class="form-control" value="{{ old('item_stock') }}" placeholder="10">
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="small font-weight-bold text-muted mb-1">商品説明・詳細</label>
                                <textarea class="form-control" name="item_detail" rows="4" placeholder="商品の詳細な説明を入力してください">{{ old('item_detail') }}</textarea>
                            </div>

                            <input type="hidden" name="redirect" value="{{ session('redirect') }}">

                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <a href="{{ url('/item') }}" class="text-secondary small font-weight-bold text-decoration-none">
                                    <i class="mdi mdi-arrow-left mr-1"></i> 一覧に戻る
                                </a>
                                <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2 shadow-sm" style="background-color: #4f46e5; border-color: #4f46e5;">
                                    <i class="mdi mdi-check mr-1"></i> 登録する
                                </button>
                            </div>

                            {{-- 類似商品モーダル --}}
                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content border-0 shadow-lg rounded-lg">
                                        <div class="modal-header bg-warning text-dark border-0">
                                            <h5 class="modal-title font-weight-bold" id="exampleModalLabel" style="font-size: 1rem;">
                                                <i class="mdi mdi-alert-outline mr-1"></i> 重複登録の確認（類似商品あり）
                                            </h5>
                                            <button type="button" class="close text-dark" data-dismiss="modal" aria-label="閉じる">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <p class="text-muted small mb-3">入力された商品名と類似する既存商品が見つかりました。重複がないかご確認ください。</p>
                                            <div class="bg-light p-3 rounded border">
                                                @if (session('item'))
                                                    @foreach (session('item') as $itm)
                                                        <div class="font-weight-bold text-dark py-1" id="modalBody"><i class="mdi mdi-tag-outline mr-2 text-secondary"></i>{{ $itm }}</div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 bg-light">
                                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-dismiss="modal">キャンセル</button>
                                            <button type="submit" class="btn btn-primary btn-sm px-4 font-weight-bold" style="background-color: #4f46e5; border-color: #4f46e5;">確認して登録</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- 類似商品モーダル表示 --}}
<script>
    window.addItemRedirect = @json(session('redirect'));
</script>
<script src="{{ asset('js/app.js') }}" defer></script>
@endsection