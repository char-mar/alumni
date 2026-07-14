<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$password_confirmation = $_POST['password_confirmation'] ?? '';
$institution_id = (int) ($_POST['institution_id'] ?? 0);
$department = $_POST['department'] ?? '';
$program = $_POST['program'] ?? '';
$completion_year = $_POST['completion_year'] ?? '';
$position_held = $_POST['position_held'] ?? '';

if (empty($username) || strlen($username) < 3) {
    set_flash('error', 'Username must be at least 3 characters');
    redirect('/register.php');
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Valid email is required');
    redirect('/register.php');
}
$existing = db_fetch("SELECT id FROM users WHERE email = ?", [$email]);
if ($existing) {
    set_flash('error', 'Email already registered');
    redirect('/register.php');
}
if (empty($password) || strlen($password) < 6) {
    set_flash('error', 'Password must be at least 6 characters');
    redirect('/register.php');
}
if ($password !== $password_confirmation) {
    set_flash('error', 'Passwords do not match');
    redirect('/register.php');
}
if (!$institution_id) {
    set_flash('error', 'Please select an institution');
    redirect('/register.php');
}

$hashed_password = password_hash($password, PASSWORD_BCRYPT);
db_insert('users', [
    'username' => $username,
    'email' => $email,
    'password' => $hashed_password,
    'institution_id' => $institution_id,
    'department' => $department,
    'program' => $program,
    'completion_year' => $completion_year,
    'position_held' => $position_held,
    'role' => 'graduate',
]);

set_flash('success', 'Registration successful. Please login.');
redirect('/login.php');
