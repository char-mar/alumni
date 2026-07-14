<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$reported_user_id = (int) ($_POST['reported_user_id'] ?? 0);
$reason = $_POST['reason'] ?? '';

if (empty($reason)) {
    set_flash('error', 'Please provide a reason');
    back();
}

db_insert('reports', [
    'reporter_id' => current_user_id(),
    'reported_user_id' => $reported_user_id,
    'reason' => $reason,
]);

$super_admins = db_fetch_all("SELECT id FROM users WHERE role = 'super_admin'");
foreach ($super_admins as $sa) {
    db_insert('notifications', [
        'user_id' => $sa->id,
        'type' => 'report',
        'message' => 'A new report has been filed',
        'from_user_id' => current_user_id(),
    ]);
}

set_flash('success', 'User reported to super admin');
back();
