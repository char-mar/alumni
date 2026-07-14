document.addEventListener('DOMContentLoaded', function () {
    var messageForm = document.getElementById('message-form');
    var messageInput = document.getElementById('message-input');
    var chatMessages = document.getElementById('chat-messages');

    if (messageForm) {
        messageForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var receiverId = this.dataset.receiverId;
            var message = messageInput.value.trim();

            if (!message) return;

            fetch(BASE_PATH + '/actions/send-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'receiver_id=' + receiverId + '&message=' + encodeURIComponent(message),
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        messageInput.value = '';
                        appendMessage(message, 'sent', data.message_id);
                        scrollToBottom();
                    }
                })
                .catch(function (err) { console.error('Send message error:', err); });
        });
    }

    function appendMessage(text, type, msgId) {
        if (!chatMessages) return;

        var now = new Date();
        var time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        var div = document.createElement('div');
        div.className = 'message ' + type;
        if (msgId) div.dataset.msgId = msgId;
        div.innerHTML = '<div class="msg-content"><p>' + escapeHtml(text) + '</p><span class="msg-time">' + time + '</span></div>';
        if (type === 'sent' && msgId) {
            var delBtn = document.createElement('button');
            delBtn.className = 'delete-msg';
            delBtn.dataset.msgId = msgId;
            delBtn.innerHTML = '<i class="fa-solid fa-trash"></i>';
            div.appendChild(delBtn);
        }
        chatMessages.appendChild(div);
    }

    function scrollToBottom() {
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    scrollToBottom();

    if (chatMessages) {
        chatMessages.addEventListener('click', function (e) {
            var delBtn = e.target.closest('.delete-msg');
            if (!delBtn) return;
            if (!confirm('Delete this message?')) return;
            var msgId = delBtn.dataset.msgId;
            fetch(BASE_PATH + '/actions/delete-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'message_id=' + msgId,
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        delBtn.closest('.message').remove();
                    }
                })
                .catch(function (err) { console.error('Delete error:', err); });
        });
    }

    if (chatMessages && messageForm) {
        setInterval(function () {
            var receiverId = messageForm.dataset.receiverId;
            if (!receiverId) return;

            fetch(BASE_PATH + '/api/get-messages.php?user_id=' + receiverId)
                .then(function (res) { return res.json(); })
                .then(function (messages) {
                    var existingIds = new Set();
                    chatMessages.querySelectorAll('.message').forEach(function (msg) {
                        var id = msg.dataset.msgId;
                        if (id) existingIds.add(parseInt(id));
                    });

                    messages.forEach(function (msg) {
                        if (!existingIds.has(msg.id)) {
                            var div = document.createElement('div');
                            var type = msg.sender_id === parseInt(receiverId) ? 'received' : 'sent';
                            div.className = 'message ' + type;
                            div.dataset.msgId = msg.id;
                            div.innerHTML = '<div class="msg-content"><p>' + escapeHtml(msg.message) + '</p><span class="msg-time">' + formatTime(msg.created_at) + '</span></div>';
                            if (type === 'sent') {
                                var delBtn = document.createElement('button');
                                delBtn.className = 'delete-msg';
                                delBtn.dataset.msgId = msg.id;
                                delBtn.innerHTML = '<i class="fa-solid fa-trash"></i>';
                                div.appendChild(delBtn);
                            }
                            chatMessages.appendChild(div);
                        }
                    });

                    scrollToBottom();
                })
                .catch(function () {});
        }, 3000);
    }

    function formatTime(dateStr) {
        var date = new Date(dateStr);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }
});
