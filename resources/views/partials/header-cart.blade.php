<li class="icon-list-item">
    <a href="{{ route('cart.index') }}" class="cart-icon-wrap" aria-label="Giỏ hàng, {{ $cartCount }} sản phẩm">
        <i class="icon-list-icon fa-solid fa-cart-shopping"></i>
        @if ($cartCount > 0)
            <span class="cart-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
        @endif
    </a>
</li>
