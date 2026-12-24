// Dùng chung cho khung chat của khách và trang trả lời của quản trị viên.
(function () {
    const panel = document.getElementById('chat-panel');
    const button = document.getElementById('chat-btn');
    const logs = document.getElementById('chat-logs');
    const isOpen = () => !panel || panel.classList.contains('active');

    if (button) {
        button.addEventListener('click', () => {
            button.setAttribute('aria-expanded', panel.classList.toggle('active'));
            if (isOpen() && logs) {
                load();
                setTimeout(() => document.querySelector('#chat-input-box input').focus(), 300);
            }
        });
    }
    if (!logs) return; // khách chưa đăng nhập

    const form = document.getElementById('chat-input-box');
    const input = form.querySelector('input');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    let lastId = 0;

    function show(message) {
        if (message.id <= lastId) return; // tin vừa gửi có thể về lại qua lần hỏi định kỳ
        lastId = message.id;
        const item = document.createElement('div');
        item.className = 'item ' + (message.mine ? 'msg-mine' : 'msg-theirs');
        // textContent: tin nhắn chứa thẻ HTML chỉ hiện thành chữ (bản cũ dùng innerHTML nên bị chèn mã).
        item.textContent = message.body;
        const time = document.createElement('small');
        time.textContent = message.time;
        item.append(time);
        logs.append(item);
        logs.scrollTop = logs.scrollHeight;
    }

    function notice(text) {
        logs.querySelector('.chat-notice')?.remove();
        if (!text) return;
        const div = document.createElement('div');
        div.className = 'chat-notice';
        div.textContent = text;
        logs.append(div);
        logs.scrollTop = logs.scrollHeight;
    }

    async function load() {
        try {
            const response = await fetch(logs.dataset.chatUrl + '?after=' + lastId, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) throw new Error(response.status);
            const messages = await response.json();
            if (messages.length) notice('');
            messages.forEach(show);
            if (lastId === 0) notice('Hãy gửi câu hỏi đầu tiên, cửa hàng sẽ trả lời sớm.');
        } catch {
            notice('Mất kết nối, đang thử lại...');
        }
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = input.value.trim();
        if (!body) return;
        input.value = '';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ body }),
            });
            if (response.status === 429) throw new Error('Bạn gửi quá nhanh, vui lòng đợi một chút.');
            if (!response.ok) throw new Error('Không gửi được tin nhắn. Vui lòng tải lại trang.');
            await load(); // hỏi lại từ tin cuối để không bỏ sót tin bên kia gửi cùng lúc
            notice('');
        } catch (error) {
            input.value = body;
            notice(error.message);
        }
    });

    if (!panel) load();
    setInterval(() => isOpen() && !document.hidden && load(), 4000);
})();
