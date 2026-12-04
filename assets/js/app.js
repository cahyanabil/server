/* =============================================
   Instagram Clone – Frontend JS
   ============================================= */

// ---- Like toggle ----
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-like');
    if (!btn) return;

    const postId   = btn.dataset.postId;
    const countEl  = document.querySelector(`.like-count[data-post-id="${postId}"]`);

    fetch('/pages/like.php', {
        method : 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body   : `post_id=${postId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('liked', data.liked);
            btn.querySelector('i').className = data.liked ? 'fa fa-heart' : 'fa fa-heart';
            if (data.liked) {
                btn.querySelector('i').style.color = '#ed4956';
            } else {
                btn.querySelector('i').style.color = '';
            }
            if (countEl) countEl.textContent = data.likes + (data.likes === 1 ? ' suka' : ' suka');
        }
    })
    .catch(console.error);
});

// ---- Comment submit (AJAX) ----
document.addEventListener('submit', function (e) {
    if (!e.target.classList.contains('ajax-comment-form')) return;
    e.preventDefault();

    const form    = e.target;
    const postId  = form.dataset.postId;
    const input   = form.querySelector('.comment-input');
    const comment = input.value.trim();
    if (!comment) return;

    fetch('/pages/comment.php', {
        method : 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body   : `post_id=${postId}&comment=${encodeURIComponent(comment)}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const list = document.querySelector(`.comments-list[data-post-id="${postId}"]`);
            if (list) {
                const div = document.createElement('div');
                div.className = 'comment-item';
                div.innerHTML = `<span class="username">${data.username}</span>${escHtml(data.comment)}`;
                list.appendChild(div);
            }
            input.value = '';
        }
    })
    .catch(console.error);
});

// ---- Comment input enable/disable submit ----
document.addEventListener('input', function (e) {
    if (!e.target.classList.contains('comment-input')) return;
    const btn = e.target.closest('form').querySelector('button[type="submit"]');
    if (btn) btn.disabled = !e.target.value.trim();
});

// ---- Image preview for create post ----
const fileInput = document.getElementById('postImage');
if (fileInput) {
    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const preview = document.getElementById('imagePreview');
        const area    = document.getElementById('uploadArea');
        const reader  = new FileReader();
        reader.onload = ev => {
            preview.src     = ev.target.result;
            preview.style.display = 'block';
            if (area) area.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    const uploadArea = document.getElementById('uploadArea');
    if (uploadArea) {
        uploadArea.addEventListener('click', () => fileInput.click());
    }
}

// ---- Follow toggle ----
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-follow');
    if (!btn) return;

    const userId = btn.dataset.userId;

    fetch('/pages/follow.php', {
        method : 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body   : `user_id=${userId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.textContent   = data.following ? 'Berhenti Ikuti' : 'Ikuti';
            btn.classList.toggle('following', data.following);
        }
    })
    .catch(console.error);
});

// ---- Escape HTML helper ----
function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
