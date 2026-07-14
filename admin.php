<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$role = current_user_role();
if (!in_array($role, ['admin', 'executive'])) {
    set_flash('error', 'You do not have permission to access this page');
    redirect('/');
}

$current_user = db_fetch("SELECT * FROM users WHERE id = ?", [current_user_id()]);
$institution_id = $current_user->institution_id;
$institution = db_fetch("SELECT * FROM institutions WHERE id = ?", [$institution_id]);

$total_users = 0; $result = db_fetch("SELECT COUNT(*) as count FROM users WHERE institution_id = ?", [$institution_id]);
$total_users = $result ? $result->count : 0;

$reports_count = count(db_fetch_all("SELECT * FROM reports WHERE status = 'pending'"));

$result = db_fetch("SELECT COALESCE(SUM(amount), 0) as total FROM donations WHERE institution_id = ? AND status IN ('success', 'pending')", [$institution_id]);
$donation_total = $result ? (float) $result->total : 0;
$result = db_fetch("SELECT COUNT(*) as count FROM donations WHERE institution_id = ? AND status IN ('success', 'pending')", [$institution_id]);
$donation_count = $result ? $result->count : 0;

$users = db_fetch_all(
    "SELECT u.*, i.name as institution_name FROM users u JOIN institutions i ON u.institution_id = i.id WHERE u.institution_id = ? ORDER BY u.created_at DESC",
    [$institution_id]
);
$pending_reports = db_fetch_all(
    "SELECT r.*, reporter.username as reporter_name, reported.username as reported_name
     FROM reports r JOIN users reporter ON r.reporter_id = reporter.id JOIN users reported ON r.reported_user_id = reported.id
     WHERE r.status = 'pending' ORDER BY r.created_at DESC"
);
$donations = db_fetch_all(
    "SELECT d.*, u.username FROM donations d LEFT JOIN users u ON d.user_id = u.id WHERE d.institution_id = ? AND d.status IN ('success', 'pending') ORDER BY d.created_at DESC LIMIT 10",
    [$institution_id]
);
$pending_donations = db_fetch_all(
    "SELECT d.*, u.username FROM donations d LEFT JOIN users u ON d.user_id = u.id WHERE d.institution_id = ? AND d.status = 'pending' ORDER BY d.created_at DESC",
    [$institution_id]
);

$page_title = 'Admin Dashboard';
require __DIR__ . '/inc/header.php';
?>
<section class="admin-section">
    <h2>Admin Dashboard - <?= escape($institution->name ?? '') ?></h2>

    <div class="stats-grid">
        <div class="stat-card"><h3><?= $total_users ?></h3><p>Total Users</p></div>
        <div class="stat-card"><h3><?= $total_users ?></h3><p>Graduates</p></div>
        <div class="stat-card"><h3><?= $reports_count ?></h3><p>Pending Reports</p></div>
        <div class="stat-card stat-donation"><h3>GHS <?= number_format($donation_total, 2) ?></h3><p>Donations (<?= $donation_count ?> total, <?= count($pending_donations) ?> pending)</p></div>
    </div>

    <?php if (!empty($pending_donations)): ?>
        <div class="admin-table">
            <h3>Pending Donations <span class="badge"><?= count($pending_donations) ?></span></h3>
            <table>
                <thead><tr><th>Donor</th><th>Email</th><th>Amount</th><th>Date</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($pending_donations as $d): ?>
                        <tr>
                            <td><?= escape($d->donor_name) ?></td>
                            <td><?= escape($d->donor_email) ?></td>
                            <td>GHS <?= number_format($d->amount, 2) ?></td>
                            <td><?= date('M j, Y', strtotime($d->created_at)) ?></td>
                            <td>
                                <form action="<?= base_url('/actions/admin-confirm-donation.php') ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="donation_id" value="<?= $d->id ?>">
                                    <button type="submit" class="btn-small btn-success">Confirm</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if (!empty($donations)): ?>
        <div class="admin-table">
            <h3>Recent Donations</h3>
            <table>
                <thead><tr><th>Donor</th><th>Email</th><th>Amount</th><th>Status</th><th>Message</th><th>Date</th></tr></thead>
                <tbody>
                    <?php foreach ($donations as $d): ?>
                        <tr>
                            <td><?= escape($d->donor_name) ?></td>
                            <td><?= escape($d->donor_email) ?></td>
                            <td>GHS <?= number_format($d->amount, 2) ?></td>
                            <td><span class="status-badge status-<?= $d->status ?>"><?= ucfirst($d->status) ?></span></td>
                            <td><?= escape($d->message ?? '-') ?></td>
                            <td><?= date('M j, Y', strtotime($d->created_at)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="admin-actions">
        <h3>Post Announcement</h3>
        <form action="<?= base_url('/actions/admin-announcement.php') ?>" method="post">
            <div class="form-group"><input type="text" name="title" placeholder="Announcement title" required></div>
            <div class="form-group"><textarea name="content" rows="4" placeholder="Announcement content..." required></textarea></div>
            <button type="submit" class="btn">Post Announcement</button>
        </form>
    </div>

    <div class="admin-table">
        <h3>Manage Users</h3>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= escape($u->username) ?></td>
                        <td><?= escape($u->email) ?></td>
                        <td>
                            <?php if ($u->role !== 'super_admin'): ?>
                                <form action="<?= base_url('/actions/admin-change-role.php') ?>" method="post">
                                    <input type="hidden" name="user_id" value="<?= $u->id ?>">
                                    <select name="role" onchange="this.form.submit()">
                                        <option value="admin" <?= $u->role === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        <option value="executive" <?= $u->role === 'executive' ? 'selected' : '' ?>>Executive</option>
                                        <option value="graduate" <?= $u->role === 'graduate' ? 'selected' : '' ?>>Graduate</option>
                                        <option value="general" <?= $u->role === 'general' ? 'selected' : '' ?>>General</option>
                                    </select>
                                </form>
                            <?php else: ?>
                                Super Admin
                            <?php endif; ?>
                        </td>
                        <td><?= $u->is_active ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <?php if ($u->role !== 'super_admin'): ?>
                                <form action="<?= base_url('/actions/admin-toggle-active.php') ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?= $u->id ?>">
                                    <button type="submit" class="btn-small <?= $u->is_active ? 'btn-danger' : 'btn-success' ?>">
                                        <?= $u->is_active ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($pending_reports)): ?>
        <div class="admin-table">
            <h3>Pending Reports</h3>
            <table>
                <thead><tr><th>Reporter</th><th>Reported</th><th>Reason</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($pending_reports as $report): ?>
                        <tr>
                            <td><?= escape($report->reporter_name ?? '') ?></td>
                            <td><?= escape($report->reported_name ?? '') ?></td>
                            <td><?= escape($report->reason) ?></td>
                            <td>
                                <form action="<?= base_url('/actions/super-admin-resolve-report.php') ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="report_id" value="<?= $report->id ?>">
                                    <button type="submit" class="btn-small">Resolve</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
