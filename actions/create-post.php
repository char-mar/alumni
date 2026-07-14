<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';
redirect_if_not_logged_in();

$content = $_POST['content'] ?? '';
$image = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image = upload_file($_FILES['image'], 'posts');
}

if (empty($content) && !$image) {
    set_flash('error', 'Post must have content or an image');
    back();
}

db_insert('posts', [
    'user_id' => current_user_id(),
    'content' => $content,
    'image' => $image,
]);

set_flash('success', 'Post created successfully');
back();
