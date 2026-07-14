<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$donations = db_fetch_all(
    "SELECT d.*, i.name as institution_name FROM donations d JOIN institutions i ON d.institution_id = i.id WHERE d.user_id = ? ORDER BY d.created_at DESC",
    [current_user_id()]
);
$result = db_fetch("SELECT COALESCE(SUM(amount), 0) as total FROM donations WHERE user_id = ? AND status = 'success'", [current_user_id()]);
$total_donated = $result ? (float) $result->total : 0;

$page_title = 'My Donations';
require __DIR__ . '/inc/header.php';
?>
<section class="donation-history">
    <div class="history-header">
        <h2>My Donations</h2>
        <div class="total-donated">
            <span class="total-label">Total Donated</span>
            <span class="total-amount">GHS <?= number_format($total_donated, 2) ?></span>
        </div>
    </div>

    <?php if (empty($donations)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-hand-holding-heart"></i>
            <h3>No donations yet</h3>
            <p>Your donation history will appear here once you make your first contribution.</p>
            <a href="<?= base_url('/donate.php') ?>" class="btn btn-primary">Make a Donation</a>
        </div>
    <?php else: ?>
        <div class="donation-list">
            <?php foreach ($donations as $d): ?>
                <div class="donation-card <?= $d->status ?>">
                    <div class="donation-main">
                        <div class="donation-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div class="donation-info">
                            <h4><?= escape($d->institution_name) ?></h4>
                            <span class="donation-ref"><?= escape($d->reference) ?></span>
                            <span class="donation-date"><?= date('M j, Y', strtotime($d->created_at)) ?></span>
                        </div>
                        <div class="donation-amount-status">
                            <span class="donation-amount">GHS <?= number_format($d->amount, 2) ?></span>
                            <span class="donation-status status-<?= $d->status ?>">
                                <?php if ($d->status === 'success'): ?>
                                    <i class="fa-solid fa-circle-check"></i> Paid
                                <?php elseif ($d->status === 'pending'): ?>
                                    <i class="fa-solid fa-clock"></i> Pending
                                <?php else: ?>
                                    <i class="fa-solid fa-circle-xmark"></i> Failed
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <?php if ($d->message): ?>
                        <div class="donation-message">
                            <i class="fa-solid fa-quote-left"></i>
                            <?= escape($d->message) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<style>
.donation-history { width: 100%; max-width: 640px; margin: 0 auto; padding: 1rem; }
.history-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
.history-header h2 { font-size: 1.4rem; color: #1a1a2e; }
.total-donated { background: #f0fdf4; padding: 0.6rem 1.2rem; border-radius: 10px; text-align: center; }
.total-label { display: block; font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
.total-amount { font-size: 1.2rem; font-weight: 700; color: #16a34a; }
.empty-state { text-align: center; padding: 3rem 1rem; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
.empty-state i { font-size: 3rem; color: #d1d5db; margin-bottom: 0.75rem; }
.empty-state h3 { color: #1a1a2e; margin-bottom: 0.4rem; }
.empty-state p { color: #6b7280; font-size: 0.9rem; margin-bottom: 1.25rem; }
.donation-list { display: flex; flex-direction: column; gap: 0.75rem; }
.donation-card { background: #fff; border-radius: 12px; padding: 1.25rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid transparent; }
.donation-card.success { border-left-color: #16a34a; }
.donation-card.pending { border-left-color: #f59e0b; }
.donation-card.failed { border-left-color: #ef4444; }
.donation-main { display: flex; align-items: center; gap: 1rem; }
.donation-icon { width: 44px; height: 44px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #1864ab; font-size: 1.2rem; flex-shrink: 0; }
.donation-info { flex: 1; min-width: 0; }
.donation-info h4 { font-size: 0.95rem; color: #1a1a2e; margin-bottom: 0.15rem; }
.donation-ref { display: block; font-size: 0.72rem; color: #9ca3af; font-family: monospace; }
.donation-date { display: block; font-size: 0.78rem; color: #6b7280; margin-top: 0.1rem; }
.donation-amount-status { text-align: right; flex-shrink: 0; }
.donation-amount { display: block; font-size: 1rem; font-weight: 700; color: #1a1a2e; }
.donation-status { display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.75rem; font-weight: 500; margin-top: 0.15rem; }
.status-success { color: #16a34a; }
.status-pending { color: #f59e0b; }
.status-failed { color: #ef4444; }
.donation-message { margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #f3f4f6; font-size: 0.85rem; color: #6b7280; font-style: italic; }
.donation-message i { font-size: 0.7rem; color: #d1d5db; margin-right: 0.3rem; }
</style>
<?php require __DIR__ . '/inc/footer.php'; ?>
