<div class="sidebar-search" id="searchOverlay" role="dialog" aria-label="Tìm kiếm sản phẩm">
    <div class="sitenav-search">
        <div class="search-container">
            <div class="row">
                <div class="logo">
                    <div class="wrap-logo">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('shop.name') }}"></a>
                    </div>
                </div>
                <div class="wpo-wrapper-search">
                    <form action="{{ route('products.index') }}" method="GET" id="searchForm" data-suggest-url="{{ route('products.suggest') }}">
                        <div class="wpo-search-inner">
                            <input required id="inputSearchAuto" class="input-search" name="q" maxlength="100" autocomplete="off" type="text" placeholder="Tìm kiếm sản phẩm..." aria-label="Từ khóa">
                            <button type="submit" class="btn-search" aria-label="Tìm kiếm"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                        <div id="ajaxSearchResults" class="ajaxSearchResults">
                            <div class="resultsContent" id="searchResultsContent"></div>
                            <div class="search-view-more" id="searchViewMore" hidden>
                                <a href="#" class="search-view-more-link" id="viewMoreLink">Xem thêm <span id="remainingCount">0</span> sản phẩm</a>
                            </div>
                        </div>
                        <div class="search-suggest">
                            <ul>
                                @foreach (['Áo khoác', 'Quần kaki', 'Thắt lưng'] as $keyword)
                                    <li class="item"><a href="{{ route('products.index', ['q' => $keyword]) }}">{{ $keyword }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </form>
                </div>
                <div class="actions">
                    <button type="button" class="btn-close-search" id="closeSearch" aria-label="Đóng tìm kiếm"></button>
                </div>
            </div>
        </div>
    </div>
</div>
