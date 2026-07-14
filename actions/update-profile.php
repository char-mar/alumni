<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$user_id = current_user_id();
$data = [
    'username' => $_POST['username'] ?? '',
    'bio' => $_POST['bio'] ?? '',
    'department' => $_POST['department'] ?? '',
];

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $image = upload_file($_FILES['profile_image'], 'profiles');
    if ($image) {
        $old_user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
        if ($old_user && $old_user->profile_image && $old_user->profile_image !== 'default.jpg') {
            $old_path = __DIR__ . '/../uploads/' . $old_user->profile_image;
            if (file_exists($old_path)) unlink($old_path);
        }
        $data['profile_image'] = $image;
    }
}

db_update('users', $data, 'id = :id', ['id' => $user_id]);
set_flash('success', 'Profile updated');
back();
