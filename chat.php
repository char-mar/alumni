<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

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

$page_title = 'Chat - The Graduates';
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
                        <a href="<?= base_url('/chat-conversation.php?id=' . $conv->other_user_id) ?>" class="conversation-item">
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
            <div class="no-chat-selected">
                <i class="fa-solid fa-comments"></i>
                <p>Select a conversation to start chatting</p>
            </div>
        </div>
    </div>
</section>
<script src="<?= assets_url('js/chat.js') ?>"></script>
<?php require __DIR__ . '/inc/footer.php'; ?>
