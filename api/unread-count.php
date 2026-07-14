<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$result = db_fetch("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE", [current_user_id()]);
$count = $result ? $result->count : 0;

json_response(['count' => $count]);
