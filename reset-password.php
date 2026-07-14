<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (is_logged_in()) redirect('/');

$token = $_GET['token'] ?? '';
if (!$token) {
    set_flash('error', 'Invalid reset link');
    redirect('/login.php');
}

$user = db_fetch("SELECT * FROM users WHERE remember_token = ?", [$token]);
if (!$user) {
    set_flash('error', 'Invalid or expired reset link');
    redirect('/login.php');
}

$page_title = 'Reset Password - The Graduates';
require __DIR__ . '/inc/auth-header.php';
?>
<div class="register-container">
    <h3>Reset Password</h3>
    <p style="text-align:center;color:#666;margin-bottom:1.25rem;font-size:0.9rem;">
        Enter your new password below.
    </p>

    <?php if ($error = get_flash('error')): ?>
        <div class="alert alert-error" style="color:red;margin-bottom:15px;"><?= escape($error) ?></div>
    <?php endif; ?>

    <form class="register" action="<?= base_url('/actions/reset-password.php') ?>" method="post">
        <input type="hidden" name="token" value="<?= escape($token) ?>">

        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" placeholder="Min. 6 characters" required minlength="6">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat password" required>
        </div>

        <button type="submit">Reset Password</button>
        <div class="login-link">
            <a href="<?= base_url('/login.php') ?>">Back to Login</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/inc/auth-footer.php'; ?>
