{{-- $i là số thứ tự dòng, hoặc __i__ trong mẫu để JavaScript nhân bản --}}
@php($field = fn (string $name) => "variants[$i][$name]")
<tr>
    <td>
        @if (! empty($row['id']))
            <input type="hidden" name="{{ $field('id') }}" value="{{ $row['id'] }}">
            <input type="hidden" name="{{ $field('old_stock') }}" value="{{ $product->variants->firstWhere('id', $row['id'])?->stock ?? 0 }}">
        @endif
        <input type="text" name="{{ $field('sku') }}" class="form-control form-control-sm" value="{{ $row['sku'] ?? '' }}" maxlength="50" placeholder="Tự tạo" aria-label="Mã SKU">
        @error("variants.$i.sku") <div class="invalid-text">{{ $message }}</div> @enderror
    </td>
    <td>
        <input type="text" name="{{ $field('color') }}" class="form-control form-control-sm" value="{{ $row['color'] ?? '' }}" maxlength="50" placeholder="VD: Đen" aria-label="Màu">
        @error("variants.$i.color") <div class="invalid-text">{{ $message }}</div> @enderror
        @error("variants.$i.id") <div class="invalid-text">{{ $message }}</div> @enderror
    </td>
    <td>
        <select name="{{ $field('size') }}" class="form-select form-select-sm" aria-label="Size">
            @foreach (App\Http\Requests\ProductRequest::SIZES as $size)
                <option value="{{ $size }}" @selected(($row['size'] ?? 'M') === $size)>{{ $size }}</option>
            @endforeach
        </select>
        @error("variants.$i.size") <div class="invalid-text">{{ $message }}</div> @enderror
    </td>
    <td>
        <input type="number" name="{{ $field('extra_price') }}" class="form-control form-control-sm" value="{{ $row['extra_price'] ?? 0 }}" min="0" aria-label="Giá thêm">
        @error("variants.$i.extra_price") <div class="invalid-text">{{ $message }}</div> @enderror
    </td>
    <td>
        <input type="number" name="{{ $field('stock') }}" class="form-control form-control-sm" value="{{ $row['stock'] ?? 0 }}" min="0" aria-label="Tồn kho">
        @error("variants.$i.stock") <div class="invalid-text">{{ $message }}</div> @enderror
    </td>
    <td><input type="checkbox" name="{{ $field('is_active') }}" value="1" class="form-check-input" @checked($row['is_active'] ?? false) aria-label="Đang bán"></td>
    <td>
        @if (empty($row['id']))
            <button type="button" class="btn btn-danger btn-sm" data-remove-row aria-label="Bỏ dòng này">✖</button>
        @endif
    </td>
</tr>
