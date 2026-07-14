<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$institution_id = $_GET['institution_id'] ?? '';
$search = $_GET['search'] ?? '';
$role = current_user_role();

$visible_roles = match ($role) {
    'super_admin' => ['super_admin', 'admin', 'graduate', 'general'],
    'admin' => ['super_admin', 'admin', 'graduate', 'general'],
    'executive' => ['admin', 'executive', 'graduate', 'general'],
    'graduate' => ['graduate', 'general'],
    default => ['super_admin', 'admin', 'executive', 'graduate', 'general'],
};

$where = ["u.id != :current_user_id"];
$params = ['current_user_id' => current_user_id()];

$placeholders = [];
foreach ($visible_roles as $i => $r) {
    $key = "visible_role_$i";
    $placeholders[] = ":$key";
    $params[$key] = $r;
}
$where[] = 'u.role IN (' . implode(',', $placeholders) . ')';

if ($institution_id) {
    $where[] = 'u.institution_id = :institution_id';
    $params['institution_id'] = $institution_id;
}
if ($search) {
    $where[] = '(u.username LIKE :search OR u.department LIKE :search2 OR u.program LIKE :search3)';
    $params['search'] = "%$search%";
    $params['search2'] = "%$search%";
    $params['search3'] = "%$search%";
}

$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$alumni = db_fetch_all(
    "SELECT u.*, i.name as institution_name FROM users u JOIN institutions i ON u.institution_id = i.id $where_clause ORDER BY u.username ASC",
    $params
);
$institutions = db_fetch_all("SELECT * FROM institutions ORDER BY name ASC");

$page_title = 'Alumni Directory';
require __DIR__ . '/inc/header.php';
?>
<section class="alumni-section">
    <h2>Alumni Directory</h2>

    <form class="alumni-filters" method="get" action="<?= base_url('/alumni.php') ?>">
        <input type="text" name="search" placeholder="Search by name, department or program..."
               value="<?= escape($search) ?>">
        <select name="institution_id">
            <option value="">All Institutions</option>
            <?php foreach ($institutions as $inst): ?>
                <option value="<?= $inst->id ?>" <?= $institution_id == $inst->id ? 'selected' : '' ?>>
                    <?= escape($inst->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><i class="fa-solid fa-search"></i> Search</button>
    </form>

    <div class="alumni-grid">
        <?php if (!empty($alumni)): ?>
            <?php foreach ($alumni as $alumnus): ?>
                <a href="<?= base_url('/profile.php?id=' . $alumnus->id) ?>" class="alumni-card">
                    <img src="<?= profile_image_url($alumnus->profile_image ?? null, $alumnus->username ?? '') ?>" alt="">
                    <h4><?= escape($alumnus->username) ?></h4>
                    <p><?= escape($alumnus->institution_name) ?></p>
                    <p class="program"><?= escape($alumnus->program ?? '') ?></p>
                    <span class="role-badge"><?= escape(ucfirst($alumnus->role)) ?></span>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column:1/-1;text-align:center;padding:40px;">No alumni found</p>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
