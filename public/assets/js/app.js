document.addEventListener('DOMContentLoaded', function () {
    initLikeButtons();
    initFollowButtons();
    initShareButtons();
    initTabSwitching();
    initChatSearch();
    initImagePreview();
    initDropdowns();
    autoHideAlerts();
});

var BASE_PATH = window.location.pathname.split('/').slice(0, 2).join('/');

function autoHideAlerts() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });
}

function initLikeButtons() {
    document.querySelectorAll('.like-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (e.target.closest('.like-count')) return;
            var postId = this.dataset.postId;
            var countSpan = this.querySelector('.like-count');

            fetch(BASE_PATH + '/actions/like-post.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'post_id=' + postId,
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.liked) {
                        this.classList.add('liked');
                    } else {
                        this.classList.remove('liked');
                    }
                    if (countSpan) countSpan.textContent = data.count;
                }.bind(this))
                .catch(function (err) { console.error('Like error:', err); });
        });
    });
}

function initDropdowns() {
    document.addEventListener('click', function (e) {
        var likeCount = e.target.closest('.like-count');
        if (likeCount) {
            e.stopPropagation();
            toggleDropdown('likes-dropdown-' + likeCount.dataset.postId);
            return;
        }

        var commentCount = e.target.closest('.comment-count');
        if (commentCount) {
            e.stopPropagation();
            toggleDropdown('comments-dropdown-' + commentCount.dataset.postId);
            return;
        }

        var commentToggle = e.target.closest('.comment-toggle');
        if (commentToggle) {
            e.stopPropagation();
            var postId = commentToggle.dataset.postId;
            var input = document.getElementById('comment-input-' + postId);
            if (input) input.focus();
        }
    });
}

function toggleDropdown(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

function initFollowButtons() {
    document.querySelectorAll('.follow-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var userId = this.dataset.userId;
            var icon = this.querySelector('i');
            var text = this.querySelector('span');

            fetch(BASE_PATH + '/actions/follow-user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'user_id=' + userId,
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.following) {
                        this.classList.add('following');
                        icon.className = 'fa-solid fa-user-check';
                        text.textContent = 'Following';
                    } else {
                        this.classList.remove('following');
                        icon.className = 'fa-solid fa-user-plus';
                        text.textContent = 'Follow';
                    }
                }.bind(this))
                .catch(function (err) { console.error('Follow error:', err); });
        });
    });
}

function initShareButtons() {
    document.querySelectorAll('.share-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var postId = this.dataset.postId;
            var url = window.location.origin + BASE_PATH + '/profile.php?id=' + postId;

            if (navigator.share) {
                navigator.share({ title: 'Check this post', url: url }).catch(function () {});
            } else {
                navigator.clipboard.writeText(url).then(function () {
                    var original = this.innerHTML;
                    this.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
                    setTimeout(function () { this.innerHTML = original; }.bind(this), 2000);
                }.bind(this)).catch(function () {});
            }
        });
    });
}

function initTabSwitching() {
    document.querySelectorAll('.tags').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.tags').forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');
        });
    });
}

function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(function (tc) { tc.style.display = 'none'; });
    var tab = document.getElementById(tabName + '-tab');
    if (tab) tab.style.display = 'block';
}

function initChatSearch() {
    var searchInput = document.getElementById('search-users');
    var searchResults = document.getElementById('search-results');
    if (!searchInput || !searchResults) return;

    var searchTimeout;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        var query = this.value.trim();

        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(function () {
            fetch(BASE_PATH + '/api/search-users.php?q=' + encodeURIComponent(query))
                .then(function (res) { return res.json(); })
                .then(function (users) {
                    searchResults.innerHTML = '';
                    if (users.length === 0) {
                        searchResults.style.display = 'none';
                        return;
                    }

                    users.forEach(function (user) {
                        var a = document.createElement('a');
                        a.href = BASE_PATH + '/chat-conversation.php?id=' + user.id;
                        var imgUrl = user.profile_image && user.profile_image !== 'default.jpg'
    ? BASE_PATH + '/uploads/' + user.profile_image
    : 'https://api.dicebear.com/7.x/avataaars/svg?seed=' + encodeURIComponent(user.username || 'default');
                        a.innerHTML = '<img src="' + imgUrl + '" alt="">' +
                            '<span>' + escapeHtml(user.username) + '</span>';
                        searchResults.appendChild(a);
                    });

                    searchResults.style.display = 'block';
                })
                .catch(function () {});
        }, 300);
    });

    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });
}

function initImagePreview() {
    var input = document.getElementById('image-input');
    var preview = document.getElementById('image-preview');
    var previewImg = document.getElementById('preview-img');
    var removeBtn = document.getElementById('remove-image');

    if (!input || !preview || !previewImg) return;

    input.addEventListener('change', function () {
        var file = this.files[0];
        if (!file) {
            preview.style.display = 'none';
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            input.value = '';
            preview.style.display = 'none';
            previewImg.src = '';
        });
    }
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
