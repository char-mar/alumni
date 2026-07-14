<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$comment_id = (int) ($_POST['comment_id'] ?? 0);
$comment = db_fetch("SELECT * FROM comments WHERE id = ?", [$comment_id]);

if ($comment && $comment->user_id === current_user_id()) {
    db_delete('comments', 'id = :id', ['id' => $comment_id]);
}

back();
