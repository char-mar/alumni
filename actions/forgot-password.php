<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

$email = $_POST['email'] ?? '';

if (empty($email)) {
    set_flash('error', 'Please enter your email address');
    redirect('/forgot-password.php');
}

$user = db_fetch("SELECT * FROM users WHERE email = ?", [$email]);

if (!$user) {
    set_flash('error', 'No account found with that email address');
    redirect('/forgot-password.php');
}

$token = bin2hex(random_bytes(32));
db_update('users', ['remember_token' => $token], 'id = :id', ['id' => $user->id]);

$reset_link = base_url('/reset-password.php?token=' . $token);
set_flash('success', "Password reset link generated. Click the link below to reset your password:<br><a href=\"$reset_link\" style=\"color:#1864ab;font-weight:600;\">$reset_link</a>");
redirect('/forgot-password.php');
