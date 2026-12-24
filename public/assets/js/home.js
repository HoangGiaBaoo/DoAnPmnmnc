// Banner tự chạy 4 giây một ảnh
(function () {
    const slides = document.querySelector('.slides');
    const dots = document.querySelectorAll('.dot');
    let index = 0;
    let timer;

    function show(i) {
        index = (i + dots.length) % dots.length;
        slides.style.transform = `translateX(-${index * 100}%)`;
        dots.forEach((dot, k) => dot.classList.toggle('active', k === index));
        clearInterval(timer);
        timer = setInterval(() => show(index + 1), 4000);
    }

    document.getElementById('nextBtn').addEventListener('click', () => show(index + 1));
    document.getElementById('prevBtn').addEventListener('click', () => show(index - 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    show(0);
})();

// Băng chuyền danh mục: số thẻ hiển thị tính theo màn hình (bản cũ viết cứng 4 nên hỏng trên điện thoại)
(function () {
    const wrapper = document.getElementById('categoriesWrapper');
    const prev = document.getElementById('prevBtn-cate');
    const next = document.getElementById('nextBtn-cate');
    const cards = wrapper.children;
    if (!cards.length) return;
    let index = 0;

    function update() {
        const step = cards[0].offsetWidth + 20;
        const visible = Math.max(1, Math.round((wrapper.parentElement.offsetWidth + 20) / step));
        const max = Math.max(0, cards.length - visible);
        index = Math.min(Math.max(index, 0), max);
        wrapper.style.transform = `translateX(-${index * step}px)`;
        prev.disabled = index === 0;
        next.disabled = index === max;
    }

    next.addEventListener('click', () => { index++; update(); });
    prev.addEventListener('click', () => { index--; update(); });
    window.addEventListener('resize', update);
    update();
})();

(function () {
    const container = document.getElementById('productsContainer');
    if (!container) return;
    document.getElementById('scrollLeft').addEventListener('click', () => container.scrollBy({ left: -250, behavior: 'smooth' }));
    document.getElementById('scrollRight').addEventListener('click', () => container.scrollBy({ left: 250, behavior: 'smooth' }));
})();

document.querySelectorAll('.featured-cat-tab-btn').forEach((tab) => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('.featured-cat-tab-btn').forEach((t) => t.classList.toggle('is-active', t === tab));
        document.querySelectorAll('.collection-panel').forEach((p) => { p.hidden = p.id !== tab.dataset.target; });
    });
});
