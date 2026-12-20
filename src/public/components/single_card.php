<div class="post-thumb-wrap">
    <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($title) ?>" class="post-thumb">
</div>

<div class="post-body-wrap">

    <!-- Tags row (if you have category data, pass it in) -->
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="post-tag"><?= htmlspecialchars($category ?? 'Uncategorized') ?></span>
        <span class="post-read-time ms-auto"><?= $readTime ?? '5' ?> min read</span>
    </div>
    <?php if ($isDraft): ?>
    <p class="alert alert-warning py-2" role="status">This is a draft. Only you can see it. Publish it from your <a href="profile">Profile</a>.</p>
    <?php else: ?>
    <div class="d-flex align-items-center gap-2">
        <form method="POST" action="singlePost?action=like&post_id=<?= $post_id ?>" class="m-0">
            <?= \Blog\Core\Csrf::field() ?>
            <button type="submit" class="action-btn<?= $liked ? ' liked' : '' ?>" id="like_post">
                <i class="<?= $liked ? 'ti ti-thumb-up-filled fs-6' : 'ti ti-thumb-up fs-6' ?>"></i>
                <span><?= $likes ?></span>
            </button>
        </form>
        <a href="#comments" class="action-btn" id="comment_post">
            <i class="ti ti-message fs-6"></i>
            <span><?= $commentCount ?></span>
        </a>
    </div>
    <?php endif; ?>
    <!-- Title -->
    <h1 class="post-title mb-4" id="title_post"><?= htmlspecialchars($title) ?></h1>

    <!-- Author row -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="post-author-avatar d-flex align-items-center justify-content-center fw-semibold"
            style="font-size:.85rem;color:var(--blue-deep);background:var(--blue-glow);">
            <img src="<?= htmlspecialchars($authorAvatar) ?>" alt="" />
        </div>
        <div>

            <div class="post-author-name"><a href="Author?id=<?= $authorId ?>" class="text-reset text-decoration-none"><?= htmlspecialchars($authorName) ?></a>
            </div>
            <div class="post-date"><?= htmlspecialchars($date ?? '') ?></div>
        </div>
    </div>

    <hr class="post-divider mb-4">

    <!-- Content -->
    <div class="post-content" id="title_post">
        <?= $contentHtml ?>
    </div>

    <hr class="post-divider my-4">

    <!-- Footer: actions -->
    <?php if (!$isDraft): ?>
    <div class="post-footer d-flex align-items-center justify-content-between flex-wrap gap-3">

        <!-- Like & Comment -->


        <!-- Share -->
        <button type="button" class="btn-share" data-title="<?= htmlspecialchars($title) ?>"
            data-url="<?= htmlspecialchars(ROOT . 'SinglePost?action=read&post_id=' . $post_id) ?>">
            <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                <circle cx="12.5" cy="3.5" r="1.5" stroke="currentColor" stroke-width="1.5" />
                <circle cx="3.5" cy="8" r="1.5" stroke="currentColor" stroke-width="1.5" />
                <circle cx="12.5" cy="12.5" r="1.5" stroke="currentColor" stroke-width="1.5" />
                <path d="M5 7L11 4.2M5 9L11 11.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>
            <span class="btn-share-label" aria-live="polite">Share</span>
        </button>

    </div>
    <?php endif; ?>
</div>