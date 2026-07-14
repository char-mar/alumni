<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$password_confirmation = $_POST['password_confirmation'] ?? '';

if (!$token) {
    set_flash('error', 'Invalid reset link');
    redirect('/login.php');
}

if (empty($password) || strlen($password) < 6) {
    set_flash('error', 'Password must be at least 6 characters');
    redirect('/reset-password.php?token=' . urlencode($token));
}

if ($password !== $password_confirmation) {
    set_flash('error', 'Passwords do not match');
    redirect('/reset-password.php?token=' . urlencode($token));
}

$user = db_fetch("SELECT * FROM users WHERE remember_token = ?", [$token]);

if (!$user) {
    set_flash('error', 'Invalid or expired reset link');
    redirect('/login.php');
}

$hashed_password = password_hash($password, PASSWORD_BCRYPT);
db_update('users', ['password' => $hashed_password, 'remember_token' => null], 'id = :id', ['id' => $user->id]);

set_flash('success', 'Password reset successful. Please login with your new password.');
redirect('/login.php');
