<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

if (current_user_role() !== 'super_admin') {
    set_flash('error', 'You do not have permission to access this page');
    redirect('/');
}

$institution_id = $_GET['institution_id'] ?? '';
$role_filter = $_GET['role'] ?? '';

$where = [];
$params = [];

if ($institution_id) {
    $where[] = 'u.institution_id = :institution_id';
    $params['institution_id'] = $institution_id;
}
if ($role_filter) {
    $where[] = 'u.role = :role';
    $params['role'] = $role_filter;
}

$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$users = db_fetch_all(
    "SELECT u.*, i.name as institution_name FROM users u JOIN institutions i ON u.institution_id = i.id $where_clause ORDER BY u.created_at DESC",
    $params
);
$institutions = db_fetch_all("SELECT * FROM institutions ORDER BY name ASC");

$page_title = 'Manage Users';
require __DIR__ . '/inc/header.php';
?>
<section class="super-admin-section">
    <h2>Manage Users</h2>

    <div class="admin-table">
        <div class="table-filters">
            <form method="get">
                <select name="institution_id">
                    <option value="">All Institutions</option>
                    <?php foreach ($institutions as $inst): ?>
                        <option value="<?= $inst->id ?>" <?= $institution_id == $inst->id ? 'selected' : '' ?>><?= escape($inst->name) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="role">
                    <option value="">All Roles</option>
                    <option value="super_admin" <?= $role_filter === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                    <option value="admin" <?= $role_filter === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="executive" <?= $role_filter === 'executive' ? 'selected' : '' ?>>Executive</option>
                    <option value="graduate" <?= $role_filter === 'graduate' ? 'selected' : '' ?>>Graduate</option>
                    <option value="general" <?= $role_filter === 'general' ? 'selected' : '' ?>>General</option>
                </select>
                <button type="submit">Filter</button>
            </form>
        </div>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Institution</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= escape($u->username) ?></td>
                        <td><?= escape($u->email) ?></td>
                        <td><?= escape($u->institution_name) ?></td>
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
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
