{{-- Chấm tròn minh họa một màu --}}
@php($code = config('shop.color_codes')[$color] ?? null)
<span @class(['swatch', 'swatch-unknown' => ! $code]) @if ($code) style="background-color: {{ $code }}" @endif title="{{ $color }}"></span>
