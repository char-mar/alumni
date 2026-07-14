<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

if (current_user_role() !== 'super_admin') {
    set_flash('error', 'Unauthorized');
    back();
}

$report_id = (int) ($_POST['report_id'] ?? 0);
db_update('reports', ['status' => 'resolved'], 'id = :id', ['id' => $report_id]);

set_flash('success', 'Report resolved');
back();
