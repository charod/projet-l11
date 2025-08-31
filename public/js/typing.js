document.addEventListener("DOMContentLoaded", () => {
    const chatInput = document.getElementById('messageContent');
    const typingIndicator = document.getElementById('typingIndicator');
    const recipientId = chatInput.dataset.recipientId; // ou récupérer dans un input caché
    const senderId = document.querySelector('meta[name="user-id"]').content; // dans <meta name="user-id" content="{{ auth()->id() }}">
    const articleId = chatInput.dataset.articleId;

    // Tri des users pour canal cohérent
    const users = [parseInt(recipientId), parseInt(senderId)].sort((a, b) => a - b);
    const channelName = `chat.${articleId}.${users[0]}.${users[1]}`;

    let typingTimeout;

    function sendTypingEvent() {
        window.axios.post('/chat/typing', { // Vérifie que ta route est bien celle-là
            recipient_id: recipientId,
            article_id: articleId,
            is_typing: true
        });
    }

    chatInput.addEventListener('input', () => {
        sendTypingEvent();

        clearTimeout(typingTimeout);
        typingTimeout = setTimeout(() => {
            // Envoi un événement stop typing si tu veux
            window.axios.post('/chat/typing', {
                recipient_id: recipientId,
                article_id: articleId,
                is_typing: false
            });
        }, 3000);
    });

    // Écoute l'événement broadcast UserTyping
    window.Echo.private(channelName)
        .listen('.UserTyping', (e) => {
            if (e.sender_id !== parseInt(senderId)) {
                typingIndicator.textContent = `${e.sender_name} est en train d'écrire...`;
                typingIndicator.classList.remove('d-none');

                clearTimeout(typingTimeout);
                typingTimeout = setTimeout(() => {
                    typingIndicator.classList.add('d-none');
                }, 3000);
            }
        });
});
