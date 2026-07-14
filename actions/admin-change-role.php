<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

if (!in_array(current_user_role(), ['admin', 'executive'])) {
    set_flash('error', 'Unauthorized');
    back();
}

$user_id = (int) ($_POST['user_id'] ?? 0);
$new_role = $_POST['role'] ?? '';

$current_user = db_fetch("SELECT * FROM users WHERE id = ?", [current_user_id()]);
$target_user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);

if (!$target_user || $target_user->institution_id !== $current_user->institution_id) {
    set_flash('error', 'You can only manage users in your institution');
    back();
}

if ($target_user->role === 'super_admin') {
    set_flash('error', 'You cannot change a super admin role');
    back();
}

$allowed_roles = ['admin', 'executive', 'graduate', 'general'];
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
