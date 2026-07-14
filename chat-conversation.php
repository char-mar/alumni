<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$other_user_id = (int) ($_GET['id'] ?? 0);
$other_user = db_fetch("SELECT * FROM users WHERE id = ?", [$other_user_id]);
if (!$other_user) redirect('/chat.php');

$messages = db_fetch_all(
    "SELECT m.*, u.username, u.profile_image
     FROM messages m
     JOIN users u ON m.sender_id = u.id
     WHERE (m.sender_id = ? AND m.receiver_id = ?)
        OR (m.sender_id = ? AND m.receiver_id = ?)
     ORDER BY m.created_at ASC",
    [current_user_id(), $other_user_id, $other_user_id, current_user_id()]
);

db_query(
    "UPDATE messages SET is_read = TRUE WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE",
    [$other_user_id, current_user_id()]
);

$conversations = db_fetch_all(
    "SELECT DISTINCT
            CASE WHEN m.sender_id = :user_id1 THEN m.receiver_id ELSE m.sender_id END as other_user_id,
            u.username, u.profile_image,
            (SELECT m2.message FROM messages m2
             WHERE (m2.sender_id = m.sender_id AND m2.receiver_id = m.receiver_id)
                OR (m2.sender_id = m.receiver_id AND m2.receiver_id = m.sender_id)
             ORDER BY m2.created_at DESC LIMIT 1) as last_message,
            (SELECT m2.created_at FROM messages m2
             WHERE (m2.sender_id = m.sender_id AND m2.receiver_id = m.receiver_id)
                OR (m2.sender_id = m.receiver_id AND m2.receiver_id = m.sender_id)
             ORDER BY m2.created_at DESC LIMIT 1) as last_message_time
     FROM messages m
     JOIN users u ON (CASE WHEN m.sender_id = :user_id2 THEN m.receiver_id ELSE m.sender_id END) = u.id
     WHERE m.sender_id = :user_id3 OR m.receiver_id = :user_id4
     ORDER BY last_message_time DESC",
    [
        'user_id1' => current_user_id(),
        'user_id2' => current_user_id(),
        'user_id3' => current_user_id(),
        'user_id4' => current_user_id(),
    ]
);

$page_title = 'Chat with ' . escape($other_user->username);
require __DIR__ . '/inc/header.php';
?>
<section class="chat-section">
    <div class="chat-layout">
        <div class="chat-sidebar">
            <h3>Conversations</h3>
            <div class="search-users">
                <input type="text" id="search-users" placeholder="Search users...">
                <div id="search-results" class="search-results"></div>
            </div>
            <div class="conversations-list">
                <?php if (!empty($conversations)): ?>
                    <?php foreach ($conversations as $conv): ?>
                        <a href="<?= base_url('/chat-conversation.php?id=' . $conv->other_user_id) ?>" class="conversation-item <?= $conv->other_user_id == $other_user->id ? 'active' : '' ?>">
                            <img src="<?= profile_image_url($conv->profile_image ?? null, $conv->username ?? '') ?>" alt="">
                            <div class="conv-info">
                                <h4><?= escape($conv->username) ?></h4>
                                <p class="last-msg"><?= escape(substr($conv->last_message ?? '', 0, 50)) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-conversations">No conversations yet</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="chat-main">
            <div class="chat-header">
                <img src="<?= profile_image_url($other_user->profile_image ?? null, $other_user->username ?? '') ?>" alt="">
                <h4><?= escape($other_user->username) ?></h4>
            </div>
            <div class="chat-messages" id="chat-messages">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message <?= $msg->sender_id === current_user_id() ? 'sent' : 'received' ?>" data-msg-id="<?= $msg->id ?>">
                            <div class="msg-content">
                                <p><?= nl2br(escape($msg->message)) ?></p>
                                <span class="msg-time"><?= date('g:i A', strtotime($msg->created_at)) ?></span>
                            </div>
                            <?php if ($msg->sender_id === current_user_id()): ?>
                                <button class="delete-msg" data-msg-id="<?= $msg->id ?>"><i class="fa-solid fa-trash"></i></button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="chat-input">
                <form id="message-form" data-receiver-id="<?= $other_user->id ?>">
                    <input type="text" id="message-input" placeholder="Type a message..." required>
                    <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>
<script src="<?= assets_url('js/chat.js') ?>"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
