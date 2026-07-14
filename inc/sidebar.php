<?php
$current_user_id = current_user_id();
$role = current_user_role();
$current_user = null;
if ($current_user_id) {
    $current_user = db_fetch("SELECT * FROM users WHERE id = ?", [$current_user_id]);
}
$uri = $_SERVER['REQUEST_URI'] ?? '';
$base_path = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
?>
<nav class="sidebar">
    <a href="<?= base_url() ?>" class="post-group <?= ($uri === $base_path || $uri === $base_path . '/' || str_contains($uri, 'index.php')) ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i>
        <p>Home</p>
    </a>

    <a href="<?= base_url('/chat.php') ?>" class="post-group <?= str_contains($uri, '/chat') ? 'active' : '' ?>">
        <i class="fa-solid fa-comments"></i>
        <p>Chat</p>
    </a>

    <a href="<?= base_url('/profile.php') ?>" class="post-group <?= str_contains($uri, '/profile') ? 'active' : '' ?>">
        <i class="fa-solid fa-user"></i>
        <p>Profile</p>
    </a>

    <a href="<?= base_url('/alumni.php') ?>" class="post-group <?= str_contains($uri, '/alumni') ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i>
        <p>Alumni</p>
    </a>

    <a href="<?= base_url('/notifications.php') ?>" class="post-group <?= str_contains($uri, '/notifications') ? 'active' : '' ?>">
        <i class="fa-solid fa-bell"></i>
        <p>Notifications</p>
    </a>

    <a href="<?= base_url('/donate.php') ?>" class="post-group <?= str_contains($uri, 'donate.php') && !str_contains($uri, 'donate-history') && !str_contains($uri, 'donate-success') ? 'active' : '' ?>">
        <i class="fa-solid fa-hand-holding-heart"></i>
        <p>Donate</p>
    </a>

    <a href="<?= base_url('/donate-history.php') ?>" class="post-group <?= str_contains($uri, 'history') ? 'active' : '' ?>">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <p>My Donations</p>
    </a>

    <?php if ($role === 'admin' || $role === 'executive'): ?>
        <a href="<?= base_url('/admin.php') ?>" class="post-group <?= str_contains($uri, '/admin') && !str_contains($uri, 'super-admin') ? 'active' : '' ?>">
            <i class="fa-solid fa-shield-halved"></i>
            <p>Admin</p>
        </a>
    <?php endif; ?>

    <?php if ($role === 'super_admin'): ?>
        <a href="<?= base_url('/super-admin.php') ?>" class="post-group <?= str_contains($uri, 'super-admin') ? 'active' : '' ?>">
            <i class="fa-solid fa-gavel"></i>
            <p>Super Admin</p>
        </a>
    <?php endif; ?>

    <a href="<?= base_url('/actions/logout.php') ?>" class="post-group">
        <i class="fa-solid fa-right-from-bracket"></i>
        <p>Logout</p>
    </a>
</nav>
