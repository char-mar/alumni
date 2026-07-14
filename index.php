<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/functions.php';
redirect_if_not_logged_in();

$user_id = current_user_id();
$page = max(1, (int) ($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$sql = "SELECT p.*, u.username, u.profile_image,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = :user_id) as is_liked,
               (SELECT JSON_ARRAYAGG(JSON_OBJECT('id', lu.id, 'username', lu.username, 'profile_image', lu.profile_image))
                FROM likes l JOIN users lu ON l.user_id = lu.id WHERE l.post_id = p.id) as likers,
               (SELECT JSON_ARRAYAGG(JSON_OBJECT('id', c.id, 'user_id', c.user_id, 'username', cu.username, 'profile_image', cu.profile_image, 'comment', c.comment, 'created_at', c.created_at))
                FROM comments c JOIN users cu ON c.user_id = cu.id WHERE c.post_id = p.id) as comments_list
        FROM posts p
        JOIN users u ON p.user_id = u.id
        LEFT JOIN follows f ON p.user_id = f.following_id AND f.follower_id = :user_id2
        WHERE p.user_id = :user_id3 OR f.follower_id IS NOT NULL
        ORDER BY p.created_at DESC
        LIMIT $per_page OFFSET $offset";

$posts = db_fetch_all($sql, [
    'user_id' => $user_id,
    'user_id2' => $user_id,
    'user_id3' => $user_id,
]);

foreach ($posts as $post) {
    $post->likers = $post->likers ? json_decode($post->likers) : [];
    $post->comments_list = $post->comments_list ? json_decode($post->comments_list) : [];
}

$page_title = 'Home - The Graduates';
require __DIR__ . '/inc/header.php';
?>
<section class="feed">
    <div class="create-post">
        <form action="<?= base_url('/actions/create-post.php') ?>" method="post" enctype="multipart/form-data">
            <textarea name="content" placeholder="What's on your mind?" rows="3"></textarea>
            <div class="image-preview" id="image-preview" style="display:none;">
                <img id="preview-img" src="" alt="Preview">
                <button type="button" class="remove-image" id="remove-image">&times;</button>
            </div>
            <div class="post-actions">
                <label class="upload-btn">
                    <i class="fa-solid fa-image"></i> Photo
                    <input type="file" name="image" accept="image/*" hidden id="image-input">
                </label>
                <button type="submit" class="btn-post">Post</button>
            </div>
        </form>
    </div>

    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <section class="post-card">
                <div class="profile">
                    <img src="<?= profile_image_url($post->profile_image ?? null, $post->username ?? '') ?>" alt="">
                    <div>
                        <a href="<?= base_url('/profile.php?id=' . $post->user_id) ?>" class="profile-link">
                            <h4><?= escape($post->username) ?></h4>
                        </a>
                        <span><?= date('F j, Y', strtotime($post->created_at)) ?></span>
                    </div>
                    <?php if ($post->user_id === current_user_id()): ?>
                        <form action="<?= base_url('/actions/delete-post.php') ?>" method="post" class="delete-form">
                            <input type="hidden" name="post_id" value="<?= $post->id ?>">
                            <button type="submit" class="delete-btn" onclick="return confirm('Delete this post?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="post">
                    <?php if ($post->content): ?>
                        <p><?= nl2br(escape($post->content)) ?></p>
                    <?php endif; ?>
                    <?php if ($post->image): ?>
                        <img src="<?= base_url('/uploads/' . escape($post->image)) ?>" alt="post image">
                    <?php endif; ?>
                </div>
                <div class="like-comment">
                    <button class="like-btn <?= ($post->is_liked ?? false) ? 'liked' : '' ?>"
                            data-post-id="<?= $post->id ?>">
                        <i class="fa-solid fa-thumbs-up"></i>
                        Like <span class="like-count" data-post-id="<?= $post->id ?>"><?= $post->likes_count ?? 0 ?></span>
                    </button>
                    <button class="comment-toggle" data-post-id="<?= $post->id ?>">
                        <i class="fa-solid fa-comment"></i>
                        Comment <span class="comment-count" data-post-id="<?= $post->id ?>"><?= $post->comments_count ?? 0 ?></span>
                    </button>
                    <button class="share-btn" data-post-id="<?= $post->id ?>">
                        <i class="fa-solid fa-share"></i> Share
                    </button>
                </div>
                <div class="comment-section">
                    <form action="<?= base_url('/actions/add-comment.php') ?>" method="post" class="comment-form">
                        <input type="hidden" name="post_id" value="<?= $post->id ?>">
                        <input type="text" id="comment-input-<?= $post->id ?>" name="comment"
                               placeholder="Write a comment..." required>
                        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
                <div class="post-dropdown" id="likes-dropdown-<?= $post->id ?>" style="display:none;">
                    <?php if (!empty($post->likers)): ?>
                        <div class="post-dropdown-header">Liked by</div>
                        <?php foreach ($post->likers as $liker): ?>
                            <a href="<?= base_url('/profile.php?id=' . $liker->id) ?>" class="post-dropdown-item">
                                <img src="<?= profile_image_url($liker->profile_image ?? null, $liker->username ?? '') ?>" alt="">
                                <span><?= escape($liker->username) ?></span>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="post-dropdown-empty">No likes yet</div>
                    <?php endif; ?>
                </div>
                <div class="post-dropdown" id="comments-dropdown-<?= $post->id ?>" style="display:none;">
                    <?php if (!empty($post->comments_list)): ?>
                        <div class="post-dropdown-header">Comments</div>
                        <?php foreach ($post->comments_list as $comment): ?>
                            <div class="post-dropdown-item">
                                <a href="<?= base_url('/profile.php?id=' . $comment->user_id) ?>">
                                    <img src="<?= profile_image_url($comment->profile_image ?? null, $comment->username ?? '') ?>" alt="">
                                </a>
                                <div class="post-dropdown-body">
                                    <a href="<?= base_url('/profile.php?id=' . $comment->user_id) ?>">
                                        <strong><?= escape($comment->username) ?></strong>
                                    </a>
                                    <span><?= escape($comment->comment) ?></span>
                                    <?php if ($comment->user_id == current_user_id()): ?>
                                        <form action="<?= base_url('/actions/delete-comment.php') ?>" method="post" style="margin-top:4px;">
                                            <input type="hidden" name="comment_id" value="<?= $comment->id ?>">
                                            <button type="submit" style="background:none;border:none;color:#dc3545;font-size:12px;cursor:pointer;padding:0;">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="post-dropdown-empty">No comments yet</div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center;color:#888;padding:40px;">No posts in your feed yet. Follow other alumni to see their posts!</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
