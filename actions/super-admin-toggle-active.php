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

if ($user_id === current_user_id()) {
    set_flash('error', 'You cannot deactivate yourself');
    back();
}

$target_user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
if (!$target_user) {
    set_flash('error', 'User not found');
    back();
}

$new_active = $target_user->is_active ? 0 : 1;
db_update('users', ['is_active' => $new_active], 'id = :id', ['id' => $user_id]);

$status = $target_user->is_active ? 'deactivated' : 'activated';

db_insert('notifications', [
    'user_id' => $user_id,
    'type' => 'announcement',
    'message' => 'Your account has been ' . $status,
    'from_user_id' => current_user_id(),
]);

set_flash('success', "User $status successfully");
back();
