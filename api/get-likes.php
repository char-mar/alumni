<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$post_id = (int) ($_GET['post_id'] ?? 0);
$users = db_fetch_all(
    "SELECT u.id, u.username, u.profile_image FROM likes l JOIN users u ON l.user_id = u.id WHERE l.post_id = ? ORDER BY l.created_at DESC",
    [$post_id]
);
json_response($users);
