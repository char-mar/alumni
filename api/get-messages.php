<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$other_user_id = (int) ($_GET['user_id'] ?? 0);

$messages = db_fetch_all(
    "SELECT m.*, u.username, u.profile_image
     FROM messages m
     JOIN users u ON m.sender_id = u.id
     WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)
     ORDER BY m.created_at ASC",
    [current_user_id(), $other_user_id, $other_user_id, current_user_id()]
);

db_query(
    "UPDATE messages SET is_read = TRUE WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE",
    [$other_user_id, current_user_id()]
);

json_response($messages);
