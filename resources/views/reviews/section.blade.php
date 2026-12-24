<section class="reviews" id="reviews">
    <h2>Đánh giá sản phẩm</h2>
    @if ($reviewCount > 0)
        <p class="review-summary"><span class="stars" aria-hidden="true">{{ str_repeat('★', (int) round($averageRating)).str_repeat('☆', 5 - (int) round($averageRating)) }}</span> <strong>{{ number_format($averageRating, 1, ',') }}</strong>/5 ({{ $reviewCount }} đánh giá)</p>
    @else
        <p class="review-summary">Chưa có đánh giá nào.</p>
    @endif

    @if ($canReview)
        <form action="{{ route('reviews.store', $product) }}" method="POST" class="review-form" data-submit-once>
            @csrf
            <fieldset class="rating-input">
                <legend>Đánh giá của bạn</legend>
                {{-- Xếp ngược 5 → 1 để CSS tô được các sao đứng trước sao đang chọn --}}
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" class="visually-hidden" @checked((int) old('rating') === $i) required>
                    <label for="star{{ $i }}" title="{{ $i }} sao">★<span class="visually-hidden">{{ $i }} sao</span></label>
                @endfor
            </fieldset>
            @error('rating') <p class="field-error">{{ $message }}</p> @enderror
            <textarea name="content" rows="3" maxlength="1000" placeholder="Chia sẻ cảm nhận về chất vải, form dáng..." aria-label="Nội dung đánh giá">{{ old('content') }}</textarea>
            @error('content') <p class="field-error">{{ $message }}</p> @enderror
            <button type="submit" class="btn btn-buy">Gửi đánh giá</button>
        </form>
    @endif

    @foreach ($reviews as $review)
        <article class="review-item">
            <div><strong>{{ $review->user->name }}</strong> <span class="stars" aria-label="{{ $review->rating }} trên 5 sao">{{ str_repeat('★', $review->rating).str_repeat('☆', 5 - $review->rating) }}</span></div>
            <time>{{ $review->created_at->format('d/m/Y') }}</time>
            @if ($review->content)
                <p>{{ $review->content }}</p>
            @endif
        </article>
    @endforeach
</section>
