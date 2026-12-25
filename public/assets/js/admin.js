(function () {
    const sidebar = document.getElementById('sidebar');
    document.getElementById('sidebarToggle').addEventListener('click', (e) => {
        e.stopPropagation();
        sidebar.classList.toggle('open');
    });
    document.addEventListener('click', (e) => !sidebar.contains(e.target) && sidebar.classList.remove('open'));

    // <form data-confirm="..."> hỏi lại trước khi gửi
    document.addEventListener('submit', (e) => {
        if (e.target.dataset.confirm && !window.confirm(e.target.dataset.confirm)) e.preventDefault();
    });

    // Chọn ảnh xong thì xem trước ngay, quá dung lượng thì báo luôn khỏi chờ tải lên (máy chủ vẫn kiểm lại)
    document.addEventListener('change', (e) => {
        const input = e.target;
        if (!input.matches('input[type="file"][data-max-kb]') || !input.files.length) return;
        const tooBig = input.files[0].size > input.dataset.maxKb * 1024;
        input.setCustomValidity(tooBig ? `Ảnh vượt quá ${(input.dataset.maxKb / 1024).toFixed(1)} MB, vui lòng chọn ảnh nhẹ hơn.` : '');
        if (tooBig) {
            input.reportValidity();
            return;
        }
        input.closest('.image-card').querySelector('img').src = URL.createObjectURL(input.files[0]);
    });

    document.addEventListener('error', (e) => {
        if (e.target.tagName === 'IMG' && !e.target.dataset.failed) {
            e.target.dataset.failed = '1';
            e.target.src = '/assets/img/no-image.svg';
        }
    }, true);
})();
