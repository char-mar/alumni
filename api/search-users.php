<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$query = $_GET['q'] ?? '';

if (empty($query) || strlen($query) < 2) {
    json_response([]);
}

$role = current_user_role();
$visible_roles = match ($role) {
    'super_admin' => ['super_admin', 'admin', 'graduate', 'general'],
    'admin' => ['super_admin', 'admin', 'graduate', 'general'],
    'executive' => ['admin', 'executive', 'graduate', 'general'],
    'graduate' => ['graduate', 'general'],
    default => ['super_admin', 'admin', 'executive', 'graduate', 'general'],
};

$placeholders = [];
$params = ['query' => "%$query%", 'exclude_id' => current_user_id()];

foreach ($visible_roles as $i => $r) {
    $key = "visible_role_$i";
    $placeholders[] = ":$key";
    $params[$key] = $r;
}
$role_clause = 'AND u.role IN (' . implode(',', $placeholders) . ')';

$users = db_fetch_all(
    "SELECT u.id, u.username, u.profile_image, i.name as institution_name
     FROM users u
     JOIN institutions i ON u.institution_id = i.id
     WHERE (u.username LIKE :query OR u.email LIKE :query) AND u.id != :exclude_id $role_clause
     ORDER BY u.username ASC LIMIT 20",
    $params
);

json_response($users);
