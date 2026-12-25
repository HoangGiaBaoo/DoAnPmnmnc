// Lọc, sắp xếp, chuyển trang không tải lại cả trang. Không có JavaScript thì link phân trang vẫn chạy.
(function () {
    const form = document.getElementById('filterForm');
    const container = document.getElementById('productContainer');
    const range = form.querySelector('.price-range');
    const priceDisplay = document.getElementById('priceDisplay');
    const resetButton = document.getElementById('btnResetAll');
    const panel = document.getElementById('filterPanel');
    const toggleButton = document.getElementById('btnToggleFilter');
    const moreColorsButton = document.getElementById('btnMoreColors');
    let lastRequest = 0;

    function updateFilterState() {
        const price = Number(range.value);
        priceDisplay.textContent = price < Number(range.max) ? 'Đến ' + price.toLocaleString('vi-VN') + 'đ' : 'Mọi mức giá';
        range.style.setProperty('--fill', (price / Number(range.max)) * 100 + '%');
        const isFiltered = form.querySelector('input[type="radio"]:checked') || Number(range.value) < Number(range.max);
        resetButton.hidden = !isFiltered;
    }

    async function load(url, pushState = true) {
        const request = ++lastRequest;
        container.style.opacity = '0.4';
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error(response.status);
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (request !== lastRequest) return;
            container.replaceChildren(...page.getElementById('productContainer').childNodes);
            if (pushState) history.pushState({}, '', url);
        } catch {
            window.location.href = url;
        }
        container.style.opacity = '1';
    }

    function applyFilter() {
        updateFilterState();
        const params = new URLSearchParams(new FormData(form));
        if (range.value === range.max) params.delete('max_price');
        if (params.get('sort') === 'newest') params.delete('sort');
        const query = params.toString();
        load(form.action + (query ? '?' + query : ''));
    }

    range.addEventListener('input', updateFilterState);
    range.addEventListener('change', applyFilter);
    container.addEventListener('change', (e) => e.target.name === 'sort' && applyFilter());

    /** Bỏ một điều kiện lọc: 'max_price', 'size' hoặc 'color'. */
    function clearFilter(name) {
        if (name === 'max_price') {
            range.value = range.max;
            return;
        }
        form.querySelectorAll(`input[name="${name}"]`).forEach((input) => { input.checked = false; input.dataset.wasChecked = '0'; });
    }

    // Bấm lần nữa vào màu/size đang chọn thì bỏ chọn.
    form.querySelectorAll('input[type="radio"]').forEach((input) => {
        input.addEventListener('click', () => {
            if (input.dataset.wasChecked === '1') input.checked = false;
            form.querySelectorAll(`input[name="${input.name}"]`).forEach((i) => { i.dataset.wasChecked = i.checked ? '1' : '0'; });
            applyFilter();
        });
        input.dataset.wasChecked = input.checked ? '1' : '0';
    });

    resetButton.addEventListener('click', () => {
        ['max_price', 'size', 'color'].forEach(clearFilter);
        applyFilter();
    });

    container.addEventListener('click', (e) => {
        // Thẻ "Đang lọc": bỏ chọn cả ở khung bên trái, không chỉ đổi danh sách.
        const chip = e.target.closest('.active-filter');
        if (chip) {
            e.preventDefault();
            clearFilter(chip.dataset.clear);
            applyFilter();
            return;
        }
        const link = e.target.closest('.page-btn');
        if (!link) return;
        e.preventDefault();
        load(link.href);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    toggleButton.addEventListener('click', () => {
        toggleButton.setAttribute('aria-expanded', panel.classList.toggle('open'));
    });

    moreColorsButton?.addEventListener('click', () => {
        const showAll = document.getElementById('colorList').classList.toggle('show-all');
        moreColorsButton.setAttribute('aria-expanded', showAll);
        moreColorsButton.textContent = showAll ? moreColorsButton.dataset.less : moreColorsButton.dataset.more;
    });

    // Nút Quay lại của trình duyệt: tải lại để bộ lọc bên trái khớp với URL.
    window.addEventListener('popstate', () => window.location.reload());

    updateFilterState();
})();
