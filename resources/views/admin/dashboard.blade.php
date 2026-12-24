@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-3">
        @foreach ([
            ['Doanh thu', number_format($revenue, 0, ',', '.').'đ', 'bi-cash-coin'],
            ['Đơn hàng', $orderCount, 'bi-receipt'],
            ['Sản phẩm', $productCount, 'bi-box-seam'],
            ['Khách hàng', $customerCount, 'bi-people'],
        ] as [$label, $value, $icon])
            <div class="col-6 col-xl-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <small class="text-muted">{{ $label }}</small>
                            <div class="h5 mb-0">{{ $value }}</div>
                        </div>
                        <i class="bi {{ $icon }} fs-2 text-danger"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 mb-0 fw-semibold">Doanh thu theo tháng</h2>
                <small class="text-muted">Đơn hoàn thành · triệu đồng</small>
            </div>
            <div class="chart-wrapper">
                <canvas id="revenueChart" role="img" aria-label="Biểu đồ cột doanh thu 12 tháng gần nhất"
                    data-labels='@json($monthlyRevenue->keys())' data-values='@json($monthlyRevenue->values())'></canvas>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold">Đơn hàng mới nhất</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Mã ĐH</th><th>Người nhận</th><th>Thanh toán</th><th>Trạng thái</th></tr></thead>
                            <tbody>
                                @forelse ($latestOrders as $order)
                                    <tr>
                                        <td>
                                            @if (Route::has('admin.orders.show'))
                                                <a href="{{ route('admin.orders.show', $order->code) }}">#{{ $order->code }}</a>
                                            @else
                                                #{{ $order->code }}
                                            @endif
                                        </td>
                                        <td>{{ $order->receiver_name }}</td>
                                        <td class="text-end">@money($order->total)</td>
                                        <td class="text-center"><span class="badge text-bg-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Chưa có đơn hàng</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold">Sắp hết hàng <small class="text-muted">(còn từ {{ config('shop.low_stock_threshold') }} trở xuống)</small></h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Sản phẩm</th><th>Phân loại</th><th>Tồn</th></tr></thead>
                            <tbody>
                                @forelse ($lowStock as $variant)
                                    <tr>
                                        <td>{{ $variant->product->name }}</td>
                                        <td>{{ $variant->color }} / {{ $variant->size }}</td>
                                        <td class="text-center"><span class="badge text-bg-{{ $variant->stock === 0 ? 'danger' : 'warning' }}">{{ $variant->stock }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Không có</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/vendor/chartjs/chart.umd.js') }}"></script>
    <script>
        (function () {
            const canvas = document.getElementById('revenueChart');
            const toMillion = (value) => (value / 1e6).toLocaleString('vi-VN', { maximumFractionDigits: 1 });
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: JSON.parse(canvas.dataset.labels),
                    datasets: [{ data: JSON.parse(canvas.dataset.values), backgroundColor: '#9b0025', borderRadius: 6, maxBarThickness: 28 }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: (ctx) => ctx.raw.toLocaleString('vi-VN') + 'đ' } },
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: (v) => toMillion(v) + ' tr' }, grid: { color: '#eee' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        })();
    </script>
@endpush
