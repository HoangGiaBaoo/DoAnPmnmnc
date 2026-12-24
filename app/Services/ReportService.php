<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Doanh thu chỉ tính đơn Hoàn thành, theo ngày hoàn thành.
 * Trang tổng quan, trang thống kê và tệp Excel đều gọi vào đây nên số luôn khớp nhau.
 */
class ReportService
{
    /** @return array{revenue: int, orders: int, quantity: int} */
    public function summary(?CarbonImmutable $from = null, ?CarbonImmutable $to = null): array
    {
        return [
            'revenue' => (int) $this->completed($from, $to)->sum('total'),
            'orders' => $this->completed($from, $to)->count(),
            'quantity' => (int) $this->sales($from, $to)->sum('quantity'),
        ];
    }

    /**
     * Doanh thu từng tháng, tháng không bán được vẫn có mặt với số 0.
     *
     * @return Collection<string, int> "mm/yyyy" => đồng
     */
    public function monthlyRevenue(int $months = 12): Collection
    {
        $start = CarbonImmutable::now()->startOfMonth()->subMonths($months - 1);
        $totals = $this->completed($start)->get(['completed_at', 'total'])
            ->groupBy(fn (Order $order) => $order->completed_at->format('m/Y'))
            ->map(fn (Collection $orders) => $orders->sum('total'));

        return collect(range(0, $months - 1))->mapWithKeys(function (int $i) use ($start, $totals) {
            $month = $start->addMonths($i)->format('m/Y');

            return [$month => $totals->get($month, 0)];
        });
    }

    /**
     * Số lượng và tiền hàng theo sản phẩm, bán nhiều đứng trước.
     *
     * @return Collection<int, object{sku: string, product_name: string, quantity: int, amount: int}>
     */
    public function productSales(?CarbonImmutable $from = null, ?CarbonImmutable $to = null): Collection
    {
        return $this->sales($from, $to)
            ->select('product_name')
            ->selectRaw('SUM(quantity) AS quantity, SUM(quantity * unit_price) AS amount')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('quantity')->orderBy('product_name')->get();
    }

    private function completed(?CarbonImmutable $from = null, ?CarbonImmutable $to = null): Builder
    {
        return Order::where('status', OrderStatus::Completed)
            ->when($from, fn ($query) => $query->where('completed_at', '>=', $from->startOfDay()))
            ->when($to, fn ($query) => $query->where('completed_at', '<', $to->addDay()->startOfDay()));
    }

    private function sales(?CarbonImmutable $from, ?CarbonImmutable $to): \Illuminate\Database\Query\Builder
    {
        return DB::table('order_items')->whereIn('order_id', $this->completed($from, $to)->select('id'));
    }
}
