<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    set_flash('error', 'Email and password are required');
    redirect('/login.php');
}

$user = db_fetch("SELECT * FROM users WHERE email = ?", [$email]);

if (!$user || !password_verify($password, $user->password)) {
    set_flash('error', 'Invalid email or password');
    redirect('/login.php');
}

if (!$user->is_active) {
    set_flash('error', 'Your account has been deactivated');
    redirect('/login.php');
}

$_SESSION['user_id'] = $user->id;
$_SESSION['user_role'] = $user->role;
$_SESSION['username'] = $user->username;

redirect('/');
