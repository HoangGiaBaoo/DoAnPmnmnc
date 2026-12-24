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

    document.addEventListener('error', (e) => {
        if (e.target.tagName === 'IMG' && !e.target.dataset.failed) {
            e.target.dataset.failed = '1';
            e.target.src = '/assets/img/no-image.svg';
        }
    }, true);
})();
