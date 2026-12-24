// Menu người dùng, menu di động, thông báo, lớp phủ tìm kiếm
(function () {
    const userIcon = document.querySelector('.icon-user');
    if (userIcon) {
        userIcon.querySelector('.icon-button').addEventListener('click', (e) => {
            e.stopPropagation();
            userIcon.classList.toggle('active');
        });
        userIcon.querySelector('.icon-wrap').addEventListener('click', (e) => e.stopPropagation());
        document.addEventListener('click', () => userIcon.classList.remove('active'));
    }

    const menuToggle = document.querySelector('.menu-toggle');
    menuToggle.addEventListener('click', () => {
        const open = document.getElementById('mainMenu').classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', open);
    });

    document.querySelectorAll('.flash-close').forEach((button) => {
        button.addEventListener('click', () => button.parentElement.remove());
    });

    // <form data-confirm="..."> hỏi lại trước khi gửi, <form data-submit-once> chặn bấm gửi hai lần.
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) return e.preventDefault();
        if ('submitOnce' in form.dataset) {
            form.querySelectorAll('button[type="submit"]').forEach((button) => { button.disabled = true; });
        }
    });
    // Bấm Quay lại, trình duyệt khôi phục trang cũ: mở lại các nút đã khóa.
    window.addEventListener('pageshow', (e) => {
        if (e.persisted) document.querySelectorAll('[data-submit-once] button').forEach((b) => { b.disabled = false; });
    });

    // Ảnh sản phẩm là link ngoài: link hỏng thì thay bằng ảnh mặc định.
    document.addEventListener('error', (e) => {
        if (e.target.tagName === 'IMG' && !e.target.dataset.failed) {
            e.target.dataset.failed = '1';
            e.target.src = '/assets/img/no-image.svg';
        }
    }, true);
})();

(function () {
    const overlay = document.getElementById('searchOverlay');
    const form = document.getElementById('searchForm');
    const input = document.getElementById('inputSearchAuto');
    const box = document.getElementById('ajaxSearchResults');
    const list = document.getElementById('searchResultsContent');
    const more = document.getElementById('searchViewMore');
    let timer;
    let lastRequest = 0;

    function close() {
        overlay.classList.remove('show');
        document.body.classList.remove('search-open');
    }

    document.querySelector('.nav-search').addEventListener('click', () => {
        overlay.classList.add('show');
        document.body.classList.add('search-open');
        setTimeout(() => input.focus(), 200);
    });
    document.getElementById('closeSearch').addEventListener('click', close);
    overlay.addEventListener('click', (e) => e.target === overlay && close());
    document.addEventListener('keydown', (e) => e.key === 'Escape' && close());

    function showMessage(text) {
        const div = document.createElement('div');
        div.className = 'search-no-results';
        div.textContent = text;
        list.replaceChildren(div);
        more.hidden = true;
        box.classList.add('show');
    }

    // Dựng bằng textContent để tên sản phẩm không thể chèn mã HTML.
    function createItem(product) {
        const link = document.createElement('a');
        link.className = 'search-result-item';
        link.href = product.url;

        const image = document.createElement('img');
        image.className = 'search-result-img';
        image.src = product.image;
        image.alt = '';

        const info = document.createElement('div');
        info.className = 'search-result-info';
        const name = document.createElement('div');
        name.className = 'search-result-name';
        name.textContent = product.name;
        const price = document.createElement('div');
        price.className = 'search-result-price';
        price.textContent = product.price;
        info.append(name, price);

        link.append(image, info);
        return link;
    }

    async function search(keyword) {
        const request = ++lastRequest;
        showMessage('Đang tìm kiếm...');
        try {
            const response = await fetch(form.dataset.suggestUrl + '?q=' + encodeURIComponent(keyword), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }, // để Laravel không coi đây là "trang vừa xem"
            });
            if (!response.ok) throw new Error(response.status);
            const data = await response.json();
            if (request !== lastRequest) return; // người dùng đã gõ tiếp, bỏ kết quả cũ

            if (data.total === 0) return showMessage('Không tìm thấy sản phẩm phù hợp');
            list.replaceChildren(...data.products.map(createItem));

            const remaining = data.total - data.products.length;
            document.getElementById('remainingCount').textContent = remaining;
            document.getElementById('viewMoreLink').href = form.action + '?q=' + encodeURIComponent(keyword);
            more.hidden = remaining <= 0;
        } catch {
            showMessage('Có lỗi xảy ra. Vui lòng thử lại.');
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const keyword = input.value.trim();
        if (!keyword) {
            lastRequest++;
            box.classList.remove('show');
            return;
        }
        timer = setTimeout(() => search(keyword), 400);
    });
})();
