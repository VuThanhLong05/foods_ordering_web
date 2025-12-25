console.log('Chat module loaded');
const conversationId = window.CONVERSATION_ID;

if (conversationId) {
    window.Echo.private(`chat.conversation.${conversationId}`)
        .listen('.message.sent', (e) => {
            console.log('📩 New message:', e.message);
            renderMessage(e.message);
        });
}
