@extends('layouts.app')

@section('title', '在庫数量追加')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">在庫数量追加</h3>
        </div>

        {{-- バリデーションエラー --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="contents" class="mt-4">
            <form class="forms-sample" action="{{ url('/stockAdd/' . ($itemData->item_id ?? $itemData->id)) }}" method="POST">
                @csrf
                <table class="table table-bordered">
                    <thead>
                        <tr align="center" bgcolor="#FFFFFF">
                            <th>商品ID</th>
                            <th>商品名</th>
                            <th>在庫数</th>
                            <th>在庫追加数</th>
                            <th>トータル数</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($itemData))
                            <tr bgcolor="#FFFFFF" align="center">
                                <td>{{ $itemData->id }}</td>
                                <td>{{ $itemData->item_name }}</td>
                                <td>{{ $itemData->stock }}</td>
                                <td>
                                    <input 
                                        type="number" 
                                        maxlength="20" 
                                        step="1" 
                                        placeholder="数値を入力" 
                                        style="text-align: center;" 
                                        name="item_stock" 
                                        v-model.number="addStock"
                                    >
                                </td>
                                <td>
                                    <b><span v-text="sum"></span></b>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <div style="text-align: right; margin-top: 30px;">
                    <button type="submit" class="btn btn-gradient-dark">送信</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Vue.js初期データ設定 --}}
<script>
    window.initialStockData = @json($itemData->stock ?? 0);
</script>
<script src="{{ mix('js/app.js') }}" defer></script>
@endsection