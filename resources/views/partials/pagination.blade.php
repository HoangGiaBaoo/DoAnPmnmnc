@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Phân trang">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-gap">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    <a href="{{ $url }}" @class(['page-btn', 'active' => $page === $paginator->currentPage()]) @if ($page === $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                @endforeach
            @endif
        @endforeach
    </nav>
@endif
