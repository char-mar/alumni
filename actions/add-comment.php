<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$post_id = (int) ($_POST['post_id'] ?? 0);
$comment_text = $_POST['comment'] ?? '';

if (empty($comment_text)) {
    set_flash('error', 'Comment cannot be empty');
    back();
}

db_insert('comments', [
    'post_id' => $post_id,
    'user_id' => current_user_id(),
    'comment' => $comment_text,
]);

$post = db_fetch("SELECT * FROM posts WHERE id = ?", [$post_id]);
if ($post && $post->user_id !== current_user_id()) {
    db_insert('notifications', [
        'user_id' => $post->user_id,
        'type' => 'comment',
        'message' => ($_SESSION['username'] ?? 'Someone') . ' commented on your post',
        'from_user_id' => current_user_id(),
    ]);
}

set_flash('success', 'Comment added');
back();
