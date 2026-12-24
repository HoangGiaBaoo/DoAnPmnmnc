<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Support\XlsxWriter;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function index(Request $request): View
    {
        [$from, $to] = $this->range($request);

        return view('admin.reports.index', [
            'from' => $from, 'to' => $to,
            'summary' => $this->reports->summary($from, $to),
            'products' => $this->reports->productSales($from, $to),
        ]);
    }

    public function export(Request $request): Response
    {
        [$from, $to] = $this->range($request);
        $summary = $this->reports->summary($from, $to);

        $rows = [
            ['BÁO CÁO BÁN HÀNG '.config('shop.name')],
            ["Từ {$from->format('d/m/Y')} đến {$to->format('d/m/Y')}"],
            [],
            ['Doanh thu (gồm phí vận chuyển)', $summary['revenue']],
            ['Số đơn hoàn thành', $summary['orders']],
            ['Sản phẩm bán được', $summary['quantity']],
            [],
            ['Sản phẩm', 'Số lượng', 'Tiền hàng (đ)'],
            ...$this->reports->productSales($from, $to)
                ->map(fn ($row) => [$row->product_name, (int) $row->quantity, (int) $row->amount])->all(),
        ];

        return response(XlsxWriter::make($rows, 'Báo cáo'), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"bao-cao-{$from->format('Ymd')}-{$to->format('Ymd')}.xlsx\"",
        ]);
    }

    /**
     * Khoảng ngày cần xem, mặc định 30 ngày gần nhất.
     *
     * @return array{CarbonImmutable, CarbonImmutable}
     */
    private function range(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ], ['date_format' => 'Ngày không hợp lệ.']);

        $to = CarbonImmutable::parse($data['to'] ?? 'today');
        $from = isset($data['from']) ? CarbonImmutable::parse($data['from']) : $to->subDays(29);

        // Chọn ngược ngày thì đổi chỗ, khỏi bắt người dùng nhập lại.
        return $from->greaterThan($to) ? [$to, $from] : [$from, $to];
    }
}
