<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$user_id = (int) ($_POST['user_id'] ?? 0);

if ($user_id === current_user_id()) {
    json_response(['error' => 'Cannot follow yourself'], 400);
}

$existing = db_fetch("SELECT id FROM follows WHERE follower_id = ? AND following_id = ?", [current_user_id(), $user_id]);

if ($existing) {
    db_delete('follows', 'id = :id', ['id' => $existing->id]);
    $following = false;
} else {
    db_insert('follows', ['follower_id' => current_user_id(), 'following_id' => $user_id]);
    $following = true;

    db_insert('notifications', [
        'user_id' => $user_id,
        'type' => 'follow',
        'message' => ($_SESSION['username'] ?? 'Someone') . ' started following you',
        'from_user_id' => current_user_id(),
    ]);
}

$result = db_fetch("SELECT COUNT(*) as count FROM follows WHERE following_id = ?", [$user_id]);
$count = $result ? $result->count : 0;

json_response(['following' => $following, 'count' => $count]);
