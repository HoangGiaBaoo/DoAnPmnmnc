<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderService;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-20 10:00:00');
        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    /** Đặt một đơn 200.000đ mỗi cái rồi đưa về trạng thái mong muốn. */
    private function order(int $quantity, OrderStatus $status, ?string $completedAt = null, string $name = 'Áo A'): Order
    {
        $product = Product::firstWhere('name', $name) ?? Product::factory()->create(['name' => $name]);
        $variant = $product->variants()->first() ?? ProductVariant::factory()->for($product)->create(['stock' => 100]);
        $customer = User::factory()->create();
        $customer->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => $quantity]);

        $service = app(OrderService::class);
        $total = $quantity * 200_000 + ($quantity * 200_000 >= 500_000 ? 0 : 30_000);
        $order = $service->place($customer, ['receiver_name' => 'A', 'receiver_phone' => '0912345678', 'receiver_email' => 'a@b.vn', 'receiver_address' => 'Hà Nội'], $total);
        if ($status !== OrderStatus::Pending) {
            $order = $service->changeStatus($order, $status === OrderStatus::Cancelled ? $status : OrderStatus::Shipping, $this->admin, 'lý do bất kỳ');
        }
        if ($status === OrderStatus::Completed) {
            $order = $service->changeStatus($order, $status, $this->admin);
            $order->update(['completed_at' => $completedAt ?? now()]);
        }

        return $order;
    }

    public function test_revenue_counts_only_completed_orders_by_completion_date(): void
    {
        $this->order(1, OrderStatus::Completed, '2026-12-10 00:00:00');   // 230.000đ
        $this->order(3, OrderStatus::Completed, '2026-12-15 23:59:59');   // 600.000đ
        $this->order(1, OrderStatus::Completed, '2026-11-30 23:59:59');
        $this->order(1, OrderStatus::Cancelled);
        $this->order(1, OrderStatus::Shipping);
        $this->order(1, OrderStatus::Pending);

        $this->get('/admin/thong-ke?from=2026-12-10&to=2026-12-15')->assertOk()->assertSee('830.000đ')->assertSee('4 sản phẩm');
        $this->get('/admin/thong-ke?from=2026-12-15&to=2026-12-10')->assertOk()->assertSee('830.000đ');
        $this->get('/admin/thong-ke?from=2026-12-11&to=2026-12-14')->assertSee('Không có đơn hoàn thành nào');

        // Trang tổng quan phải ra cùng một con số với thống kê.
        $monthly = app(ReportService::class)->monthlyRevenue();
        $this->assertCount(12, $monthly);
        $this->assertSame([230_000, 830_000], [$monthly['11/2026'], $monthly['12/2026']]);
        $this->get('/admin')->assertSee('1.060.000đ');
    }

    public function test_products_are_ranked_by_quantity(): void
    {
        $this->order(1, OrderStatus::Completed, name: 'Bán ít');
        $this->order(5, OrderStatus::Completed, name: 'Bán chạy');

        $this->get('/admin/thong-ke')->assertSeeInOrder(['Bán chạy', '5 sản phẩm', 'Bán ít', '1 sản phẩm']);
    }

    public function test_excel_file_contains_report_with_numeric_cells(): void
    {
        $this->order(2, OrderStatus::Completed, name: 'Áo <A> & "B"');

        $response = $this->get('/admin/thong-ke/xuat-excel?from=2026-12-01&to=2026-12-31')->assertOk();
        $this->assertStringContainsString('bao-cao-20261201-20261231.xlsx', $response->headers->get('Content-Disposition'));

        $path = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($path, $response->getContent());
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path));
        $sheet = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        unlink($path);

        $last = $sheet->sheetData->row[8];
        $this->assertSame('Áo <A> & "B"', (string) $last->c[0]->is->t);
        $this->assertSame(['2', '400000'], [(string) $last->c[1]->v, (string) $last->c[2]->v]);
    }

    public function test_invalid_dates_are_rejected(): void
    {
        $this->get('/admin/thong-ke?from=hom-qua')->assertSessionHasErrors(['from' => 'Ngày không hợp lệ.']);
    }
}
