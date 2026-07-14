<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

if (current_user_role() !== 'super_admin') {
    set_flash('error', 'Unauthorized');
    back();
}

$user_id = (int) ($_POST['user_id'] ?? 0);
$new_role = $_POST['role'] ?? '';

$allowed_roles = ['super_admin', 'admin', 'executive', 'graduate', 'general'];
if (!in_array($new_role, $allowed_roles)) {
    set_flash('error', 'Invalid role');
    back();
}

db_update('users', ['role' => $new_role], 'id = :id', ['id' => $user_id]);

db_insert('notifications', [
    'user_id' => $user_id,
    'type' => 'announcement',
    'message' => 'Your role has been changed to ' . ucfirst($new_role),
    'from_user_id' => current_user_id(),
]);

set_flash('success', 'User role updated');
back();
