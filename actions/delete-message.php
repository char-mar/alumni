<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$message_id = (int) ($_POST['message_id'] ?? 0);
$deleted = db_delete('messages', 'id = :id AND sender_id = :sender_id', [
    'id' => $message_id,
    'sender_id' => current_user_id(),
]);

if ($deleted) {
    json_response(['success' => true]);
} else {
    json_response(['error' => 'Message not found or unauthorized'], 403);
}
