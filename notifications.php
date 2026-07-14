<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$notifications = db_fetch_all(
    "SELECT n.*, u.username, u.profile_image
     FROM notifications n
     LEFT JOIN users u ON n.from_user_id = u.id
     WHERE n.user_id = ?
     ORDER BY n.created_at DESC LIMIT 50",
    [current_user_id()]
);

$result = db_fetch("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE", [current_user_id()]);
$unread_count = $result ? $result->count : 0;

$page_title = 'Notifications';
require __DIR__ . '/inc/header.php';
?>
<section class="notifications-section">
    <div class="notifications-header">
        <h2>Notifications</h2>
        <?php if ($unread_count > 0): ?>
            <form action="<?= base_url('/actions/mark-all-read.php') ?>" method="post" style="display:inline;">
                <button class="btn" type="submit">Mark all as read</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="notifications-list">
        <?php if (!empty($notifications)): ?>
            <?php foreach ($notifications as $notif): ?>
                <div class="notification-item <?= !$notif->is_read ? 'unread' : '' ?>">
                    <img src="<?= profile_image_url($notif->profile_image ?? null, $notif->username ?? '') ?>" alt="">
                    <div class="notif-content">
                        <p><?= nl2br(escape($notif->message)) ?></p>
                        <span class="notif-time"><?= date('F j, Y g:i A', strtotime($notif->created_at)) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-notifications">
                <i class="fa-solid fa-bell"></i>
                <p>No notifications yet</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
