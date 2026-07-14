<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (is_logged_in()) redirect('/');

$page_title = 'Forgot Password - The Graduates';
require __DIR__ . '/inc/auth-header.php';
?>
<div class="register-container">
    <h3>Forgot Password</h3>
    <p style="text-align:center;color:#666;margin-bottom:1.25rem;font-size:0.9rem;">
        Enter your email address and we'll generate a reset link.
    </p>

    <?php if ($error = get_flash('error')): ?>
        <div class="alert alert-error" style="color:red;margin-bottom:15px;"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success = get_flash('success')): ?>
        <div class="alert alert-success" style="color:green;margin-bottom:15px;"><?= $success ?></div>
    <?php endif; ?>

    <form class="register" action="<?= base_url('/actions/forgot-password.php') ?>" method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="johndoe@gmail.com" required>
        </div>

        <button type="submit">Send Reset Link</button>
        <div class="login-link">
            <a href="<?= base_url('/login.php') ?>">Back to Login</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/inc/auth-footer.php'; ?>
