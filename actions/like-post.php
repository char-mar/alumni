<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$post_id = (int) ($_POST['post_id'] ?? 0);

$post = db_fetch("SELECT * FROM posts WHERE id = ?", [$post_id]);
if (!$post) {
    json_response(['error' => 'Post not found'], 404);
}

$existing = db_fetch("SELECT id FROM likes WHERE post_id = ? AND user_id = ?", [$post_id, current_user_id()]);

if ($existing) {
    db_delete('likes', 'id = :id', ['id' => $existing->id]);
    $liked = false;
} else {
    db_insert('likes', ['post_id' => $post_id, 'user_id' => current_user_id()]);
    $liked = true;

    if ($post->user_id !== current_user_id()) {
        db_insert('notifications', [
            'user_id' => $post->user_id,
            'type' => 'like',
            'message' => ($_SESSION['username'] ?? 'Someone') . ' liked your post',
            'from_user_id' => current_user_id(),
        ]);
    }
}

$result = db_fetch("SELECT COUNT(*) as count FROM likes WHERE post_id = ?", [$post_id]);
$count = $result ? $result->count : 0;

json_response(['liked' => $liked, 'count' => $count]);
