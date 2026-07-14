<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
http_response_code(403);
$page_title = '403 - Forbidden';
require __DIR__ . '/inc/auth-header.php';
?>
<div class="register-container">
    <h3>403 - Forbidden</h3>
    <div class="register" style="text-align:center;">
        <p>You do not have permission to access this page.</p>
        <a href="<?= base_url() ?>" style="display:inline-block;margin-top:20px;padding:10px 20px;background:rgb(24,100,171);color:white;border-radius:8px;text-decoration:none;">Go Home</a>
    </div>
</div>
<?php require __DIR__ . '/inc/auth-footer.php'; ?>
