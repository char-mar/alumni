<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (is_logged_in()) redirect('/');

$page_title = 'Login - The Graduates';
require __DIR__ . '/inc/auth-header.php';
?>
<div class="register-container">
    <h3>Welcome Back</h3>

    <?php if ($error = get_flash('error')): ?>
        <div class="alert alert-error" style="color:red;margin-bottom:15px;"><?= escape($error) ?></div>
    <?php endif; ?>
    <?php if ($success = get_flash('success')): ?>
        <div class="alert alert-success" style="color:green;margin-bottom:15px;"><?= escape($success) ?></div>
    <?php endif; ?>

    <form class="register" action="<?= base_url('/actions/login.php') ?>" method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="johndoe@gmail.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="******" required>
        </div>

        <div class="form-group" style="text-align:right;margin-top:-0.5rem;">
            <a href="<?= base_url('/forgot-password.php') ?>" style="font-size:0.85rem;color:#1864ab;text-decoration:none;">Forgot password?</a>
        </div>

        <button type="submit">Login</button>
        <div class="login-link">
            Don't have an account? <a href="<?= base_url('/register.php') ?>">Register</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/inc/auth-footer.php'; ?>
