<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$receiver_id = (int) ($_POST['receiver_id'] ?? 0);
$message_text = $_POST['message'] ?? '';

if (empty($message_text)) {
    json_response(['error' => 'Message cannot be empty'], 400);
}

$message_id = db_insert('messages', [
    'sender_id' => current_user_id(),
    'receiver_id' => $receiver_id,
    'message' => $message_text,
]);

json_response(['success' => true, 'message_id' => $message_id]);
