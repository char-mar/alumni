<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

if (!in_array(current_user_role(), ['admin', 'executive'])) {
    set_flash('error', 'Unauthorized');
    back();
}

$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';

if (empty($title) || empty($content)) {
    set_flash('error', 'Title and content are required');
    back();
}

db_insert('announcements', [
    'user_id' => current_user_id(),
    'title' => $title,
    'content' => $content,
]);

$current_user = db_fetch("SELECT * FROM users WHERE id = ?", [current_user_id()]);
$users = db_fetch_all("SELECT id FROM users WHERE institution_id = ? AND id != ?", [$current_user->institution_id, current_user_id()]);

foreach ($users as $u) {
    db_insert('notifications', [
        'user_id' => $u->id,
        'type' => 'announcement',
        'message' => $title,
        'from_user_id' => current_user_id(),
    ]);
}

set_flash('success', 'Announcement posted');
back();
