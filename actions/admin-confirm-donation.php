<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

if (!in_array(current_user_role(), ['admin', 'executive'])) {
    set_flash('error', 'Unauthorized');
    back();
}

$donation_id = (int) ($_POST['donation_id'] ?? 0);
$current_user = db_fetch("SELECT * FROM users WHERE id = ?", [current_user_id()]);
$donation = db_fetch("SELECT * FROM donations WHERE id = ?", [$donation_id]);

if (!$donation || $donation->institution_id !== $current_user->institution_id) {
    set_flash('error', 'Donation not found');
    back();
}

if ($donation->status !== 'pending') {
    set_flash('error', 'Donation already processed');
    back();
}

db_update('donations', ['status' => 'success'], 'id = :id', ['id' => $donation_id]);
set_flash('success', 'Donation confirmed successfully');
back();
