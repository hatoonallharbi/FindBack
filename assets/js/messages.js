document.addEventListener('DOMContentLoaded', () => {
    const unreadMessages = document.querySelectorAll('.message-card.unread');
    if (unreadMessages.length > 0) {
        console.log(`You have ${unreadMessages.length} unread message(s)`);
    }
});

