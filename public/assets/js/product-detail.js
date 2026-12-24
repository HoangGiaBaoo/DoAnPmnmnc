(function () {
    const form = document.getElementById('buyForm');
    const variants = JSON.parse(form.dataset.variants);
    const quantity = document.getElementById('quantity');
    const maxQuantity = Number(quantity.max);
    const stockNote = document.getElementById('stockNote');
    const submitButtons = form.querySelectorAll('button[type="submit"]');
    const chosen = {
        color: document.getElementById('selectedColor').textContent,
        size: document.getElementById('selectedSize').textContent,
    };

    const find = (color, size) => variants.find((v) => v.color === color && v.size === size);
    const hasStock = (variant) => Boolean(variant && variant.stock > 0);

    function render() {
        const variant = find(chosen.color, chosen.size);
        document.getElementById('selectedColor').textContent = chosen.color;
        document.getElementById('selectedSize').textContent = chosen.size;
        document.querySelectorAll('#colorButtons .option-btn').forEach((b) => b.classList.toggle('active', b.dataset.value === chosen.color));
        document.querySelectorAll('#sizeButtons .option-btn').forEach((b) => {
            b.classList.toggle('active', b.dataset.value === chosen.size);
            // Bản cũ cho chọn cả tổ hợp không tồn tại rồi mới báo lỗi ở giỏ hàng.
            b.classList.toggle('unavailable', !hasStock(find(chosen.color, b.dataset.value)));
        });

        const available = hasStock(variant);
        submitButtons.forEach((b) => { b.disabled = !available; });
        document.getElementById('variantId').value = variant ? variant.id : '';
        if (variant) document.getElementById('currentPrice').textContent = variant.price.toLocaleString('vi-VN') + 'đ';

        quantity.max = available ? Math.min(variant.stock, maxQuantity) : 1;
        if (Number(quantity.value) > Number(quantity.max)) quantity.value = quantity.max;
        stockNote.textContent = available ? `Còn ${variant.stock} sản phẩm` : 'Màu và size này đã hết hàng, vui lòng chọn loại khác';
        stockNote.classList.toggle('out', !available);
    }

    document.getElementById('colorButtons').addEventListener('click', (e) => {
        if (!e.target.dataset.value) return;
        chosen.color = e.target.dataset.value;
        // Size đang chọn không còn ở màu mới thì chuyển sang size còn hàng.
        if (!hasStock(find(chosen.color, chosen.size))) {
            const other = variants.find((v) => v.color === chosen.color && v.stock > 0);
            if (other) chosen.size = other.size;
        }
        render();
    });
    document.getElementById('sizeButtons').addEventListener('click', (e) => {
        if (!e.target.dataset.value) return;
        chosen.size = e.target.dataset.value;
        render();
    });

    form.querySelectorAll('.qty-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const value = (parseInt(quantity.value, 10) || 1) + Number(button.dataset.change);
            quantity.value = Math.min(Math.max(value, 1), Number(quantity.max));
        });
    });

    document.querySelectorAll('.thumbnail').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const main = document.getElementById('mainImg');
            delete main.dataset.failed;
            main.src = thumb.dataset.image;
            document.querySelectorAll('.thumbnail').forEach((t) => t.classList.toggle('active', t === thumb));
        });
    });

    document.querySelectorAll('.tab-btn').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach((t) => t.classList.toggle('active', t === tab));
            document.querySelectorAll('.tab-content').forEach((c) => c.classList.toggle('active', c.id === tab.dataset.tab));
        });
    });

    document.getElementById('copyLink').addEventListener('click', async (e) => {
        const button = e.currentTarget;
        try {
            await navigator.clipboard.writeText(window.location.href);
            button.dataset.tooltip = 'Đã sao chép';
        } catch {
            button.dataset.tooltip = 'Không sao chép được';
        }
    });

    render();
})();
