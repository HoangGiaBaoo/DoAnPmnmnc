<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public const SIZES = ['Freesize', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];

    /** Bỏ các dòng ảnh, dòng phân loại để trống hoàn toàn. */
    protected function prepareForValidation(): void
    {
        $variants = collect($this->array('variants'))->filter(fn ($row) => is_array($row)
            && (filled($row['id'] ?? null) || filled($row['color'] ?? null) || filled($row['sku'] ?? null)));

        $this->merge([
            'code' => Str::upper(trim($this->string('code'))),
            'is_active' => $this->boolean('is_active'),
            'images' => collect($this->array('images'))->filter(fn ($url) => filled($url))->all(),
            'variants' => $variants->map(fn ($row) => [...$row, 'is_active' => (bool) ($row['is_active'] ?? false)])->all(),
        ]);
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        /** @var Product|null $product */
        $product = $this->route('product');

        return [
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9-]+$/', Rule::unique('products')->ignore($product)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'original_price' => ['required', 'integer', 'between:1000,100000000'],
            'sale_price' => ['required', 'integer', 'min:1000', 'lte:original_price'],
            'material' => ['nullable', 'string', 'max:100'],
            'fit_type' => ['nullable', 'string', 'max:50'],
            'origin' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'is_active' => ['boolean'],
            'collections' => ['nullable', 'array'],
            'collections.*' => ['integer', 'exists:collections,id'],

            'images' => ['required', 'array', 'max:10'],
            'images.*' => ['string', 'max:500', 'url:http,https', 'distinct'],
            'main_image' => ['nullable', 'integer'],

            'variants' => ['required', 'array', 'max:100'],
            'variants.*.id' => ['nullable', 'integer', Rule::exists('product_variants', 'id')->where('product_id', $product?->id)],
            'variants.*.color' => ['required', 'string', 'max:50'],
            'variants.*.size' => ['required', Rule::in(self::SIZES)],
            'variants.*.sku' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9-]+$/', 'distinct:ignore_case'],
            'variants.*.extra_price' => ['required', 'integer', 'between:0,100000000'],
            'variants.*.stock' => ['required', 'integer', 'between:0,1000000'],
            'variants.*.old_stock' => ['nullable', 'integer', 'min:0'],
            'variants.*.is_active' => ['boolean'],
        ];
    }

    /** @return list<callable> */
    public function after(): array
    {
        return [function (Validator $validator) {
            $seen = [];
            foreach ($this->array('variants') as $i => $row) {
                $key = Str::lower(trim($row['color'] ?? '').'|'.($row['size'] ?? ''));
                if (isset($seen[$key])) {
                    $validator->errors()->add("variants.$i.color", 'Màu và size này bị trùng với dòng khác.');
                }
                $seen[$key] = true;

                if (filled($row['sku'] ?? null) && is_string($row['sku']) && ProductVariant::where('sku', $row['sku'])
                    ->when($row['id'] ?? null, fn ($query, $id) => $query->whereKeyNot($id))->exists()) {
                    $validator->errors()->add("variants.$i.sku", 'Mã SKU đã được sử dụng.');
                }
            }
        }];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'code.regex' => 'Mã sản phẩm chỉ gồm chữ không dấu, số và dấu gạch ngang.',
            'code.unique' => 'Mã sản phẩm đã được sử dụng (kể cả sản phẩm đã xóa).',
            'sale_price.lte' => 'Giá bán không được lớn hơn giá gốc.',
            'images.required' => 'Vui lòng nhập ít nhất một ảnh.',
            'variants.required' => 'Vui lòng nhập ít nhất một phân loại (màu, size).',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'code' => 'mã sản phẩm', 'name' => 'tên sản phẩm', 'category_id' => 'danh mục', 'brand_id' => 'thương hiệu',
            'original_price' => 'giá gốc', 'sale_price' => 'giá bán', 'material' => 'chất liệu', 'fit_type' => 'form dáng',
            'origin' => 'xuất xứ', 'short_description' => 'mô tả ngắn', 'description' => 'mô tả chi tiết',
            'images' => 'ảnh', 'images.*' => 'đường dẫn ảnh', 'collections.*' => 'bộ sưu tập',
            'variants' => 'phân loại', 'variants.*.color' => 'màu', 'variants.*.size' => 'size', 'variants.*.sku' => 'mã SKU',
            'variants.*.extra_price' => 'giá thêm', 'variants.*.stock' => 'tồn kho',
        ];
    }
}
