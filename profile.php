<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$user_id = (int) ($_GET['id'] ?? current_user_id());
$user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
if (!$user) redirect('/');

$institution = db_fetch("SELECT * FROM institutions WHERE id = ?", [$user->institution_id]);
$user_posts = db_fetch_all(
    "SELECT p.*,
            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
            (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count
     FROM posts p WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT 20",
    [$user_id]
);

$followers_count = 0;
$following_count = 0;
$is_following = false;

$result = db_fetch("SELECT COUNT(*) as count FROM follows WHERE following_id = ?", [$user_id]);
$followers_count = $result ? $result->count : 0;

$result = db_fetch("SELECT COUNT(*) as count FROM follows WHERE follower_id = ?", [$user_id]);
$following_count = $result ? $result->count : 0;

if (is_logged_in()) {
    $result = db_fetch("SELECT id FROM follows WHERE follower_id = ? AND following_id = ?", [current_user_id(), $user_id]);
    $is_following = (bool) $result;
}

$user_donations = [];
$user_total_donated = 0;
if ($user_id === current_user_id()) {
    $user_donations = db_fetch_all(
        "SELECT d.*, i.name as institution_name FROM donations d JOIN institutions i ON d.institution_id = i.id WHERE d.user_id = ? ORDER BY d.created_at DESC",
        [$user_id]
    );
    $result = db_fetch("SELECT COALESCE(SUM(amount), 0) as total FROM donations WHERE user_id = ? AND status = 'success'", [$user_id]);
    $user_total_donated = $result ? (float) $result->total : 0;
}

$page_title = escape($user->username) . ' - Profile';
require __DIR__ . '/inc/header.php';
?>
<section class="profile-section">
    <div class="profile-info">
        <img src="<?= profile_image_url($user->profile_image ?? null, $user->username ?? '') ?>" alt="">
        <p class="profile_name"><?= escape($user->username) ?></p>
        <p class="institution"><?= escape($institution->name ?? '') ?></p>
        <p class="no-friends"><?= $followers_count ?> followers &bull; <?= $following_count ?> following</p>

        <?php if ($user->bio): ?>
            <div class="profile-bio"><?= nl2br(escape($user->bio)) ?></div>
        <?php endif; ?>

        <div class="action-buttons">
            <?php if ($user_id !== current_user_id()): ?>
                <button class="btn follow-btn <?= $is_following ? 'following' : '' ?>"
                        data-user-id="<?= $user->id ?>">
                    <i class="fa-solid <?= $is_following ? 'fa-user-check' : 'fa-user-plus' ?>"></i>
                    <span><?= $is_following ? 'Following' : 'Follow' ?></span>
                </button>
                <a href="<?= base_url('/chat-conversation.php?id=' . $user->id) ?>" class="btn">
                    <i class="fa-solid fa-comment"></i> Message
                </a>
                <button class="btn btn-cancel" onclick="document.getElementById('report-form').style.display='block'">
                    <i class="fa-solid fa-flag"></i> Report
                </button>
            <?php else: ?>
                <button class="btn" onclick="document.getElementById('edit-form').style.display='block'">
                    <i class="fa-solid fa-pen"></i> Edit Profile
                </button>
            <?php endif; ?>
        </div>

        <div class="profile-details">
            <p><strong>Department:</strong> <?= escape($user->department ?? 'N/A') ?></p>
            <p><strong>Program:</strong> <?= escape($user->program ?? 'N/A') ?></p>
            <p><strong>Graduated:</strong> <?= escape($user->completion_year ?? 'N/A') ?></p>
            <p><strong>Position:</strong> <?= escape($user->position_held ?? 'N/A') ?></p>
        </div>

        <div id="report-form" class="edit-profile-form" style="display:none;">
            <h3>Report User</h3>
            <form action="<?= base_url('/actions/admin-report-user.php') ?>" method="post">
                <input type="hidden" name="reported_user_id" value="<?= $user->id ?>">
                <div class="form-group">
                    <label>Reason for reporting</label>
                    <textarea name="reason" rows="3" placeholder="Describe why you're reporting this user..." required></textarea>
                </div>
                <button type="submit" class="btn" style="background:#dc3545;">Submit Report</button>
                <button type="button" class="btn btn-cancel" onclick="document.getElementById('report-form').style.display='none'">Cancel</button>
            </form>
        </div>

        <?php if ($user_id === current_user_id()): ?>
            <div class="profile-tags" style="width:100%;">
                <button class="tags active" onclick="showTab('posts')">Posts</button>
                <button class="tags" onclick="showTab('donations')">Donations</button>
                <button class="tags" onclick="showTab('about')">About</button>
            </div>

            <div id="posts-tab" class="tab-content">
                <?php if (!empty($user_posts)): ?>
                    <?php foreach ($user_posts as $p): ?>
                        <section class="post-card" style="margin:20px 0;">
                            <div class="profile">
                                <img src="<?= profile_image_url($user->profile_image ?? null, $user->username ?? '') ?>" alt="">
                                <div>
                                    <h4><?= escape($user->username) ?></h4>
                                    <span><?= date('F j, Y', strtotime($p->created_at)) ?></span>
                                </div>
                                <form action="<?= base_url('/actions/delete-post.php') ?>" method="post" class="delete-form">
                                    <input type="hidden" name="post_id" value="<?= $p->id ?>">
                                    <button type="submit" class="delete-btn" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                            <div class="post">
                                <?php if ($p->content): ?><p><?= nl2br(escape($p->content)) ?></p><?php endif; ?>
                                <?php if ($p->image): ?><img src="<?= base_url('/uploads/' . escape($p->image)) ?>" alt=""><?php endif; ?>
                            </div>
                            <div class="like-comment">
                                <span><i class="fa-solid fa-thumbs-up"></i> <?= $p->likes_count ?? 0 ?> Likes</span>
                                <span><i class="fa-solid fa-comment"></i> <?= $p->comments_count ?? 0 ?> Comments</span>
                            </div>
                        </section>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center;color:#888;padding:20px;">No posts yet</p>
                <?php endif; ?>
            </div>

            <div id="donations-tab" class="tab-content" style="display:none;">
                <div class="profile-donations">
                    <div class="donation-summary">
                        <span class="summary-label">Total Donated</span>
                        <span class="summary-amount">GHS <?= number_format($user_total_donated, 2) ?></span>
                    </div>
                    <?php if (!empty($user_donations)): ?>
                        <div class="donations-list">
                            <?php foreach ($user_donations as $d): ?>
                                <div class="donation-item <?= $d->status ?>">
                                    <div class="donation-item-top">
                                        <div class="donation-item-info">
                                            <strong><?= escape($d->institution_name) ?></strong>
                                            <span class="donation-item-ref"><?= escape($d->reference) ?></span>
                                        </div>
                                        <div class="donation-item-right">
                                            <span class="donation-item-amount">GHS <?= number_format($d->amount, 2) ?></span>
                                            <span class="donation-item-status status-<?= $d->status ?>"><?= ucfirst($d->status) ?></span>
                                        </div>
                                    </div>
                                    <span class="donation-item-date"><?= date('M j, Y', strtotime($d->created_at)) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="donations-empty">
                            <p>No donations yet</p>
                            <a href="<?= base_url('/donate.php') ?>" class="btn">Make a Donation</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div id="about-tab" class="tab-content" style="display:none;">
                <div class="about-info">
                    <p><strong>Bio:</strong> <?= nl2br(escape($user->bio ?? 'No bio yet')) ?></p>
                    <p><strong>Department:</strong> <?= escape($user->department ?? 'N/A') ?></p>
                    <p><strong>Program:</strong> <?= escape($user->program ?? 'N/A') ?></p>
                    <p><strong>Completion Year:</strong> <?= escape($user->completion_year ?? 'N/A') ?></p>
                    <p><strong>Position Held:</strong> <?= escape($user->position_held ?? 'N/A') ?></p>
                    <p><strong>Institution:</strong> <?= escape($institution->name ?? 'N/A') ?></p>
                    <p><strong>Role:</strong> <?= escape(ucfirst($user->role)) ?></p>
                </div>
            </div>

            <div id="edit-form" class="edit-profile-form" style="display:none;">
                <h3>Edit Profile</h3>
                <form action="<?= base_url('/actions/update-profile.php') ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Profile Image</label>
                        <input type="file" name="profile_image" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= escape($user->username) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Bio</label>
                        <textarea name="bio" rows="3"><?= escape($user->bio ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" name="department" value="<?= escape($user->department ?? '') ?>">
                    </div>
                    <button type="submit" class="btn">Save Changes</button>
                    <button type="button" class="btn btn-cancel" onclick="document.getElementById('edit-form').style.display='none'">Cancel</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
