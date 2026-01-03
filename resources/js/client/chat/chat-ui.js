// console.log('✅ Chat UI loaded');

document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('chat-float-btn');
    const box = document.getElementById('chat-box');
    const closeBtn = document.getElementById('chat-close');

    if (!btn || !box || !closeBtn) {
        console.error('❌ Chat elements missing');
        return;
    }

    // 🔓 Open
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        console.log('🟢 Open chat');
        box.classList.remove('chat-hidden');
    });

    // 🔒 Close
    closeBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        console.log('🔴 Close chat');
        box.classList.add('chat-hidden');
    });

    // ❌ Click ngoài box thì đóng
    document.addEventListener('click', (e) => {
        if (!box.contains(e.target) && !btn.contains(e.target)) {
            box.classList.add('chat-hidden');
        }
    });
});
