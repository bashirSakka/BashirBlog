<div class="pc-card" data-category="<?= htmlspecialchars($category) ?>">
    <div class="pc-img-wrap">
        <img src="<?= htmlspecialchars($src) ?>" alt="Post cover" />
        <div class="pc-badge">
            <i class="ti ti-calendar" aria-hidden="true"></i>
            <?= $createdAt ?>
        </div>
    </div>
    <div class="pc-body">
        <h5 class="pc-title"><?= htmlspecialchars($title) ?></h5>
        <p class="pc-excerpt"><?= htmlspecialchars($post_content) ?></p>
        <p class="badge-filter"><?= htmlspecialchars($category) ?></p>
        <p class="pc-author d-flex align-items-center gap-2" style="font-size:.75rem; color:var(--muted);">
            <img src="<?= htmlspecialchars($authorAvatar) ?>" width="22" height="22" class="rounded-circle object-fit-cover" alt="">
            <a href="Author?id=<?= $authorId ?>" class="text-reset text-decoration-none"><?= htmlspecialchars($authorName) ?></a>
            <?php if ($isAuthorAdmin): ?>
                <span class="badge bg-warning text-dark ms-1" style="font-size:.62rem; padding:.2em .45em;">Admin</span>
            <?php endif; ?>
        </p>
        <div class="pc-divider"></div>
        <div class="pc-actions">
            <a href="SinglePost?action=read&post_id=<?= $post_id ?>" class="pc-read-more">
                Read more <i class="ti ti-arrow-right" aria-hidden="true"></i>
            </a>
            <div class="pc-meta">
                <form method="POST" action="<?= $actionUrl('like') ?>" class="m-0">
                    <?= \Blog\Core\Csrf::field() ?>
                    <button type="submit" class="pc-meta-btn<?= $liked ? ' liked' : '' ?>" title="Likes">
                        <i class="<?= $liked ? 'ti ti-thumb-up-filled fs-6' : 'ti ti-thumb-up fs-6' ?>"
                            aria-hidden="true"></i>
                        <span class="pc-count"><?= $likes ?></span>
                    </button>
                </form>
                <a href="singlePost?action=comment&post_id=<?= $post_id ?>" class="pc-meta-btn" title="Comments">
                    <i class="ti ti-message fs-6" aria-hidden="true"></i>
                    <span class="pc-count"><?= $commentCount ?></span>
                </a>
                <form method="POST" action="<?= $actionUrl('save') ?>" class="m-0">
                    <?= \Blog\Core\Csrf::field() ?>
                    <button type="submit" class="pc-meta-btn<?= $saved ? ' liked' : '' ?>" title="Save">
                        <i class="<?= $saved ? 'ti ti-archive-filled fs-6' : 'ti ti-archive fs-6' ?>"
                            aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
        <?= $delete ?>
    </div>
</div>
<br>
<br>