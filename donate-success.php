<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';

$reference = $_GET['reference'] ?? '';
if (!$reference) redirect('/donate.php');

$donation = db_fetch("SELECT * FROM donations WHERE reference = ?", [$reference]);
if (!$donation || $donation->status !== 'success') redirect('/donate.php');

$institution = db_fetch("SELECT * FROM institutions WHERE id = ?", [$donation->institution_id]);

$page_title = 'Donation Successful';
require __DIR__ . '/inc/header.php';
?>
<section class="donation-success">
    <div class="success-card">
        <div class="success-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h2>Thank You, <?= escape($donation->donor_name) ?>!</h2>
        <p class="success-subtitle">Your donation has been received successfully.</p>

        <div class="receipt">
            <div class="receipt-header">
                <h3>Donation Receipt</h3>
                <span class="receipt-ref">Ref: <?= escape($donation->reference) ?></span>
            </div>
            <div class="receipt-body">
                <div class="receipt-row">
                    <span class="label">Institution</span>
                    <span class="value"><?= escape($institution->name ?? '') ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Donor</span>
                    <span class="value"><?= escape($donation->donor_name) ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Email</span>
                    <span class="value"><?= escape($donation->donor_email) ?></span>
                </div>
                <?php if ($donation->message): ?>
                <div class="receipt-row">
                    <span class="label">Message</span>
                    <span class="value"><?= escape($donation->message) ?></span>
                </div>
                <?php endif; ?>
                <div class="receipt-row">
                    <span class="label">Date</span>
                    <span class="value"><?= date('F j, Y \a\t g:i A', strtotime($donation->created_at)) ?></span>
                </div>
                <div class="receipt-divider"></div>
                <div class="receipt-row total-row">
                    <span class="label">Amount Paid</span>
                    <span class="value amount">GHS <?= number_format($donation->amount, 2) ?></span>
                </div>
            </div>
        </div>

        <div class="success-actions">
            <p class="impact-text">Your contribution helps support the institution's programs and initiatives.</p>
            <div class="action-buttons">
                <a href="<?= base_url('/donate-history.php') ?>" class="btn btn-secondary">
                    <i class="fa-solid fa-clock-rotate-left"></i> My Donations
                </a>
                <a href="<?= base_url('/donate.php') ?>" class="btn btn-outline">
                    <i class="fa-solid fa-plus"></i> Donate Again
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.donation-success { width: 100%; max-width: 560px; margin: 0 auto; padding: 1rem; }
.success-card { background: #fff; border-radius: 16px; padding: 2.5rem 2rem; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.success-icon { font-size: 3.5rem; color: #16a34a; margin-bottom: 0.75rem; }
.success-card h2 { font-size: 1.5rem; color: #1a1a2e; margin-bottom: 0.3rem; }
.success-subtitle { color: #666; font-size: 0.95rem; margin-bottom: 1.5rem; }
.receipt { background: #f9fafb; border-radius: 12px; padding: 1.25rem; text-align: left; margin-bottom: 1.5rem; }
.receipt-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e5e7eb; }
.receipt-header h3 { font-size: 1rem; color: #1a1a2e; }
.receipt-ref { font-size: 0.75rem; color: #6b7280; background: #e5e7eb; padding: 0.2rem 0.5rem; border-radius: 4px; font-family: monospace; }
.receipt-body { display: flex; flex-direction: column; gap: 0.6rem; }
.receipt-row { display: flex; justify-content: space-between; align-items: center; }
.receipt-row .label { font-size: 0.85rem; color: #6b7280; }
.receipt-row .value { font-size: 0.9rem; color: #1a1a2e; font-weight: 500; }
.receipt-divider { height: 1px; background: #e5e7eb; margin: 0.25rem 0; }
.total-row .label { font-weight: 600; color: #1a1a2e; }
.total-row .amount { font-size: 1.1rem; font-weight: 700; color: #16a34a; }
.impact-text { color: #6b7280; font-size: 0.85rem; margin-bottom: 1rem; }
.success-actions .action-buttons { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }
.btn-secondary { background: #1864ab; color: #fff; padding: 0.65rem 1.2rem; border-radius: 8px; text-decoration: none; font-size: 0.9rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.4rem; }
.btn-secondary:hover { background: #1e4d8c; }
.btn-outline { background: transparent; color: #1864ab; padding: 0.65rem 1.2rem; border-radius: 8px; text-decoration: none; font-size: 0.9rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.4rem; border: 2px solid #1864ab; }
.btn-outline:hover { background: #1864ab; color: #fff; }
</style>
<?php require __DIR__ . '/inc/footer.php'; ?>
