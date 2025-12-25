console.log('Chat UI module loaded');
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('chat-float-btn');
    const box = document.getElementById('chat-box');
    const close = document.getElementById('chat-close');

    btn.addEventListener('click', () => {
        box.classList.remove('chat-hidden');
    });

    close.addEventListener('click', () => {
        box.classList.add('chat-hidden');
    });
});
