@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Báo cáo thống kê sản phẩm</h2>
    <hr>

    <p><strong>Tổng số sản phẩm:</strong> {{ $totalProducts }}</p>
    <p><strong>Tổng giá trị hàng tồn kho:</strong> {{ number_format($totalValue) }} đ</p>

    <hr>
    <h3>Sản phẩm tồn kho dưới 10</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên sản phẩm</th>
            <th>Tồn kho</th>
            <th>Giá</th>
        </tr>
        @forelse($lowStockProducts as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ number_format($p->price) }} đ</td>
        </tr>
        @empty
        <tr><td colspan="3">Không có sản phẩm nào tồn kho thấp</td></tr>
        @endforelse
    </table>

    <hr>
    <h3>Danh mục có nhiều sản phẩm nhất</h3>
    @if($topCategory)
        <p><strong>{{ $topCategory->name }}</strong> ({{ $topCategory->products_count }} sản phẩm)</p>
    @else
        <p>Không có danh mục nào.</p>
    @endif

    <hr>
    <h3>Giá trung bình sản phẩm theo danh mục</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Danh mục</th>
            <th>Giá trung bình</th>
        </tr>
        @foreach($avgByCategory as $cat)
            @php
                $avg = optional($cat->products->first())->avg_price ?? 0;
            @endphp
            <tr>
                <td>{{ $cat->name }}</td>
                <td>{{ number_format($avg, 0) }} đ</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
