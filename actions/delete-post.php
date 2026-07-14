<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$post_id = (int) ($_POST['post_id'] ?? 0);
$post = db_fetch("SELECT * FROM posts WHERE id = ?", [$post_id]);

if (!$post || $post->user_id !== current_user_id()) {
    set_flash('error', 'You cannot delete this post');
    back();
}

if ($post->image && file_exists(__DIR__ . '/../uploads/' . $post->image)) {
    unlink(__DIR__ . '/../uploads/' . $post->image);
}

db_delete('posts', 'id = :id', ['id' => $post_id]);
set_flash('success', 'Post deleted');
back();
