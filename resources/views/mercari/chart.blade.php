@extends('layouts.app')

@section('title', '商品別売上チャート')

@section('content')
<div class="main-panel">
    <div class="content-wrapper bg-light">
        
        {{-- パンくず＆ヘッダー --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-1 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">ダッシュボード</a></li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">売上チャート</li>
                </ol>
            </nav>
            <h3 class="font-weight-bold text-dark mb-0">商品別売上チャート</h3>
        </div>

        <div class="row">
            <div class="col-xl-12 grid-margin stretch-card">
                <div class="card border-0 shadow-sm rounded-lg bg-white">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                            <h5 class="font-weight-bold text-dark mb-0">商品別販売実績ランキング</h5>
                            <span class="text-muted small">累計販売数に基づく比率</span>
                        </div>
                        <div class="d-flex justify-content-center">
                            <div id="chart" style="height: 450px; width: 100%; max-width: 900px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
    google.charts.load('current', { packages: ['corechart'] });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var chartData = [
            ['商品名', '販売数'],
            @foreach ($items as $item)
                [{!! json_encode($item->item_name, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}, {{ (int)$item->sold_count }}],
            @endforeach
        ];

        var data = google.visualization.arrayToDataTable(chartData);

        var options = {
            title: '',
            is3D: true,
            pieHole: 0.4,
            chartArea: { width: '90%', height: '80%' },
            legend: { position: 'right', textStyle: { fontSize: 13 } }
        };

        var chart = new google.visualization.PieChart(document.getElementById('chart'));
        chart.draw(data, options);
    }
</script>
@endsection
