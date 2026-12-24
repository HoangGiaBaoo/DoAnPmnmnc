@extends('layouts.admin')

@section('title', 'Thống kê bán hàng')

@php($range = ['from' => $from->toDateString(), 'to' => $to->toDateString()])

@section('content')
    <form method="GET" class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 card-title">Thống kê theo khoảng ngày</h2>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="from">Từ ngày</label>
                    <input type="date" id="from" name="from" value="{{ $range['from'] }}" class="form-control">
                    @error('from') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="to">Đến ngày</label>
                    <input type="date" id="to" name="to" value="{{ $range['to'] }}" class="form-control">
                    @error('to') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4"><button class="btn btn-danger w-100"><i class="bi bi-search"></i> Xem thống kê</button></div>
            </div>
            <small class="text-muted">Chỉ tính đơn Hoàn thành, theo ngày hoàn thành.</small>
        </div>
    </form>

    <div class="row g-3 mb-4">
        @foreach ([
            ['Doanh thu', number_format($summary['revenue'], 0, ',', '.').'đ', 'bi-cash-coin'],
            ['Đơn hoàn thành', $summary['orders'], 'bi-receipt'],
            ['Sản phẩm bán được', $summary['quantity'], 'bi-box-seam'],
        ] as [$label, $value, $icon])
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body d-flex justify-content-between">
                        <div><small class="text-muted">{{ $label }}</small><div class="h5 mb-0">{{ $value }}</div></div>
                        <i class="bi {{ $icon }} fs-2 text-danger"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-info">Không có đơn hoàn thành nào trong khoảng ngày này.</div>
    @else
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 card-title">Top sản phẩm bán chạy</h2>
                @foreach ($products->take(5) as $product)
                    <div class="mb-3">
                        <strong>{{ $product->product_name }}</strong>
                        {{-- Dài nhất = sản phẩm đứng đầu. Bản cũ nhân cứng 5% nên bán trên 20 cái là tràn thanh. --}}
                        <div class="bar"><span style="width: {{ round($product->quantity / $products->first()->quantity * 100) }}%"></span></div>
                        <small>{{ $product->quantity }} sản phẩm</small>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 card-title mb-0">Danh sách chi tiết</h2>
                    <a href="{{ route('admin.reports.export', $range) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Xuất Excel</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Tiền hàng</th></tr></thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr><td class="text-start">{{ $product->product_name }}</td><td>{{ $product->quantity }}</td><td class="text-end">@money($product->amount)</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr class="fw-bold"><td class="text-end">Cộng tiền hàng</td><td>{{ $products->sum('quantity') }}</td><td class="text-end">@money($products->sum('amount'))</td></tr></tfoot>
                    </table>
                </div>
                <small class="text-muted">Doanh thu = tiền hàng + phí vận chuyển.</small>
            </div>
        </div>
    @endif
@endsection
