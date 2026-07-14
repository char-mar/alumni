<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

$institutions = db_fetch_all("SELECT * FROM institutions ORDER BY name ASC");

$page_title = 'Donate - The Graduates';
require __DIR__ . '/inc/header.php';
?>
<section class="donate-section">
    <h2>Make a Donation</h2>
    <p class="donate-intro">Support your alma mater or any institution of your choice.</p>

    <?php if ($error = get_flash('error')): ?>
        <div class="alert alert-error"><?= escape($error) ?></div>
    <?php endif; ?>

    <div class="donate-form-wrapper">
        <form action="<?= base_url('/actions/initialize-donation.php') ?>" method="post" class="donate-form">
            <div class="form-group">
                <label for="amount">Amount (GHS)</label>
                <input type="number" name="amount" id="amount" min="1" step="0.01" placeholder="e.g. 50" required>
            </div>

            <div class="form-group">
                <label for="institution_id">Institution</label>
                <select name="institution_id" id="institution_id" required>
                    <option value="">Select institution</option>
                    <?php foreach ($institutions as $inst): ?>
                        <option value="<?= $inst->id ?>"><?= escape($inst->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="donor_name">Your Name</label>
                <input type="text" name="donor_name" id="donor_name" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label for="donor_email">Your Email</label>
                <input type="email" name="donor_email" id="donor_email" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label for="message">Message (optional)</label>
                <textarea name="message" id="message" rows="3" placeholder="A short message..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Donate with Paystack</button>
        </form>
    </div>
</section>

<style>
.donate-section { max-width: 600px; margin: 0 auto; padding: 2rem 1rem; }
.donate-intro { color: #666; margin-bottom: 2rem; }
.donate-form-wrapper { background: #fff; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.donate-form .form-group { margin-bottom: 1.25rem; }
.donate-form label { display: block; font-weight: 600; margin-bottom: 0.4rem; color: #333; }
.donate-form input, .donate-form select, .donate-form textarea { width: 100%; padding: 0.7rem 0.9rem; border: 1px solid #ddd; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box; }
.donate-form input:focus, .donate-form select:focus, .donate-form textarea:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
.donate-form .btn { width: 100%; padding: 0.85rem; font-size: 1rem; font-weight: 600; background: #3b82f6; color: #fff; border: none; border-radius: 8px; cursor: pointer; }
.donate-form .btn:hover { background: #2563eb; }
</style>
<?php require __DIR__ . '/inc/footer.php'; ?>
