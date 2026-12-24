<?php

namespace App\Services;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\HtmlCleaner;
use App\Support\UniqueSlug;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductService
{
    /**
     * Lưu sản phẩm cùng ảnh, bộ sưu tập, phân loại trong một giao dịch.
     *
     * @param  array<string, mixed>  $data  dữ liệu đã kiểm bởi ProductRequest
     */
    public function save(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->fill([
                ...collect($data)->except(['images', 'main_image', 'variants', 'collections'])->all(),
                'description' => HtmlCleaner::clean($data['description'] ?? null),
            ]);
            $product->slug ??= UniqueSlug::make('products', $data['name']);
            $product->save();

            $product->collections()->sync($data['collections'] ?? []);
            $this->saveImages($product, $data['images'], $data['main_image'] ?? null);
            foreach ($data['variants'] as $row => $variant) {
                $this->saveVariant($product, $row, $variant);
            }

            return $product;
        });
    }

    /** Ảnh chính được đưa lên đầu, vì ảnh đại diện là ảnh có sort_order nhỏ nhất. */
    private function saveImages(Product $product, array $urls, int|string|null $mainKey): void
    {
        $main = $urls[$mainKey] ?? reset($urls);
        $product->images()->delete();
        foreach ([$main, ...array_diff($urls, [$main])] as $order => $url) {
            $product->images()->create(['url' => $url, 'sort_order' => $order]);
        }
    }

    private function saveVariant(Product $product, int|string $row, array $data): void
    {
        $variant = isset($data['id'])
            ? $product->variants()->lockForUpdate()->findOrFail($data['id'])
            : new ProductVariant(['product_id' => $product->id, 'stock' => 0]);

        // Cộng phần chênh lệch thay vì ghi đè: trong lúc quản trị mở form, khách vẫn có thể đang mua.
        $stock = $variant->stock + $data['stock'] - ($variant->exists ? $data['old_stock'] ?? $variant->stock : 0);
        if ($stock < 0) {
            throw ValidationException::withMessages(["variants.$row.stock" => "Khách vừa mua thêm, hiện chỉ còn $variant->stock. Vui lòng nhập lại."]);
        }

        $variant->fill([
            'color' => trim($data['color']),
            'size' => $data['size'],
            'size_order' => array_search($data['size'], ProductRequest::SIZES, true),
            'sku' => $data['sku'] ?? $variant->sku ?? $this->makeSku($product, $data),
            'extra_price' => $data['extra_price'],
            'stock' => $stock,
            'is_active' => $data['is_active'],
        ])->save();
    }

    /** JKT001 + Đen + M => JKT001-DEN-M, trùng thì thêm số. */
    private function makeSku(Product $product, array $data): string
    {
        $base = Str::upper(Str::limit($product->code, 20, '').'-'.Str::limit(Str::slug($data['color']), 18, '').'-'.$data['size']);
        $sku = $base;
        for ($i = 2; ProductVariant::where('sku', $sku)->exists(); $i++) {
            $sku = "$base-$i";
        }

        return $sku;
    }
}
