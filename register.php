<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

if (is_logged_in()) redirect('/');

$institutions = db_fetch_all("SELECT * FROM institutions ORDER BY name ASC");

$page_title = 'Register - The Graduates';
require __DIR__ . '/inc/auth-header.php';
?>
<div class="register-container">
    <h3>Get Started</h3>

    <?php if ($error = get_flash('error')): ?>
        <div class="alert alert-error" style="color:red;margin-bottom:15px;"><?= escape($error) ?></div>
    <?php endif; ?>

    <form class="register" action="<?= base_url('/actions/register.php') ?>" method="post">
        <div class="form-group">
            <label for="username">Full Name</label>
            <input type="text" id="username" name="username" placeholder="John Doe" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="johndoe@gmail.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="******" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="******" required>
        </div>

        <div class="form-group">
            <label for="institution_id">Institution</label>
            <select id="institution_id" name="institution_id" required>
                <option value="">Select Institution</option>
                <?php foreach ($institutions as $inst): ?>
                    <option value="<?= $inst->id ?>"><?= escape($inst->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="department">Department</label>
            <input type="text" id="department" name="department" placeholder="Information Technology Education">
        </div>

        <div class="form-group">
            <label for="program">Program</label>
            <input type="text" id="program" name="program" placeholder="BSc. Information Technology Education">
        </div>

        <div class="form-group">
            <label for="completion_year">Completion Year</label>
            <input type="number" id="completion_year" name="completion_year" placeholder="2026" min="1950" max="2030">
        </div>

        <div class="form-group">
            <label for="position_held">Position Held</label>
            <input type="text" id="position_held" name="position_held" placeholder="SRC General Secretary">
        </div>

        <button type="submit">Register</button>
        <div class="login-link">
            Already have an account? <a href="<?= base_url('/login.php') ?>">Login</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/inc/auth-footer.php'; ?>
