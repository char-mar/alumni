<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

if (current_user_role() !== 'super_admin') {
    set_flash('error', 'You do not have permission to access this page');
    redirect('/');
}

$total_users = 0; $result = db_fetch("SELECT COUNT(*) as count FROM users");
$total_users = $result ? $result->count : 0;

$stats = [
    'total_users' => $total_users,
    'super_admins' => 0,
    'admins' => 0,
    'executives' => 0,
    'graduates' => 0,
    'pending_reports' => count(db_fetch_all("SELECT * FROM reports WHERE status = 'pending'")),
];

foreach (['super_admin', 'admin', 'executive', 'graduate'] as $role) {
    $result = db_fetch("SELECT COUNT(*) as count FROM users WHERE role = ?", [$role]);
    $stats["{$role}s"] = $result ? $result->count : 0;
}

$result = db_fetch("SELECT COALESCE(SUM(amount), 0) as total FROM donations WHERE status = 'success'");
$stats['donation_total'] = $result ? (float) $result->total : 0;
$result = db_fetch("SELECT COUNT(*) as count FROM donations WHERE status = 'success'");
$stats['donation_count'] = $result ? $result->count : 0;

$institutions = db_fetch_all("SELECT * FROM institutions ORDER BY name ASC");
$institution_counts = [];
foreach ($institutions as $inst) {
    $result = db_fetch("SELECT COUNT(*) as count FROM users WHERE institution_id = ?", [$inst->id]);
    $institution_counts[$inst->id] = ['name' => $inst->name, 'count' => $result ? $result->count : 0];
}

$donation_by_institution = db_fetch_all(
    "SELECT i.id, i.name, COALESCE(SUM(d.amount), 0) as total, COUNT(d.id) as count
     FROM institutions i LEFT JOIN donations d ON i.id = d.institution_id AND d.status = 'success'
     GROUP BY i.id, i.name ORDER BY total DESC"
);
$recent_reports = db_fetch_all(
    "SELECT r.*, reporter.username as reporter_name, reported.username as reported_name
     FROM reports r JOIN users reporter ON r.reporter_id = reporter.id JOIN users reported ON r.reported_user_id = reported.id
     WHERE r.status = 'pending' ORDER BY r.created_at DESC"
);
$all_users = db_fetch_all("SELECT * FROM users ORDER BY created_at DESC");

$page_title = 'Super Admin Dashboard';
require __DIR__ . '/inc/header.php';
?>
<section class="super-admin-section">
    <h2>Super Admin Dashboard</h2>

    <div class="stats-grid">
        <div class="stat-card"><h3><?= $stats['total_users'] ?></h3><p>Total Users</p></div>
        <div class="stat-card"><h3><?= $stats['super_admins'] ?></h3><p>Super Admins</p></div>
        <div class="stat-card"><h3><?= $stats['admins'] ?></h3><p>Admins</p></div>
        <div class="stat-card"><h3><?= $stats['executives'] ?></h3><p>Executives</p></div>
        <div class="stat-card"><h3><?= $stats['graduates'] ?></h3><p>Graduates</p></div>
        <div class="stat-card"><h3><?= $stats['pending_reports'] ?></h3><p>Pending Reports</p></div>
        <div class="stat-card"><h3>GHS <?= number_format($stats['donation_total'], 2) ?></h3><p>Total Donations (<?= $stats['donation_count'] ?>)</p></div>
    </div>

    <div class="institution-stats">
        <h3>Users per Institution</h3>
        <div class="inst-grid">
            <?php foreach ($institution_counts as $ic): ?>
                <div class="inst-card">
                    <h4><?= escape($ic['name']) ?></h4>
                    <p><?= $ic['count'] ?> users</p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="admin-table">
        <h3>Donations by Institution</h3>
        <table>
            <thead><tr><th>Institution</th><th>Total Donations</th><th>Count</th></tr></thead>
            <tbody>
                <?php foreach ($donation_by_institution as $d): ?>
                    <tr>
                        <td><?= escape($d->name) ?></td>
                        <td>GHS <?= number_format($d->total, 2) ?></td>
                        <td><?= $d->count ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-table">
        <h3>All Users</h3>
        <div class="table-filters">
            <form method="get" action="<?= base_url('/super-admin-users.php') ?>">
                <select name="institution_id">
                    <option value="">All Institutions</option>
                    <?php foreach ($institutions as $inst): ?>
                        <option value="<?= $inst->id ?>"><?= escape($inst->name) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="role">
                    <option value="">All Roles</option>
                    <option value="super_admin">Super Admin</option>
                    <option value="admin">Admin</option>
                    <option value="executive">Executive</option>
                    <option value="graduate">Graduate</option>
                    <option value="general">General</option>
                </select>
                <button type="submit">Filter</button>
            </form>
        </div>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Institution</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($all_users as $u): ?>
                    <tr>
                        <td><?= escape($u->username) ?></td>
                        <td><?= escape($u->email) ?></td>
                        <td><?= escape($institution_counts[$u->institution_id]['name'] ?? '') ?></td>
                        <td>
                            <form action="<?= base_url('/actions/super-admin-change-role.php') ?>" method="post">
                                <input type="hidden" name="user_id" value="<?= $u->id ?>">
                                <select name="role" onchange="this.form.submit()">
                                    <option value="super_admin" <?= $u->role === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                                    <option value="admin" <?= $u->role === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="executive" <?= $u->role === 'executive' ? 'selected' : '' ?>>Executive</option>
                                    <option value="graduate" <?= $u->role === 'graduate' ? 'selected' : '' ?>>Graduate</option>
                                    <option value="general" <?= $u->role === 'general' ? 'selected' : '' ?>>General</option>
                                </select>
                            </form>
                        </td>
                        <td><?= $u->is_active ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <?php if ($u->id !== current_user_id()): ?>
                                <form action="<?= base_url('/actions/super-admin-toggle-active.php') ?>" method="post" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?= $u->id ?>">
                                    <button type="submit" class="btn-small <?= $u->is_active ? 'btn-danger' : 'btn-success' ?>"
                                            onclick="return confirm('<?= $u->is_active ? 'Deactivate' : 'Activate' ?> this user?')">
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

    <?php if (!empty($recent_reports)): ?>
        <div class="admin-table">
            <h3>Pending Reports</h3>
            <table>
                <thead><tr><th>Reporter</th><th>Reported</th><th>Reason</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($recent_reports as $report): ?>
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
