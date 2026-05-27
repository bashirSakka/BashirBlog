<?php if (!empty($likedPosts) || !empty($commentedPosts)): ?>

    <ul class="nav nav-pills mb-4 gap-1" id="historyTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active d-flex align-items-center gap-2" id="liked-tab-btn"
                data-bs-toggle="pill" data-bs-target="#liked-tab" type="button" role="tab">
                <i class="fa-solid fa-heart"></i> Liked
                <span class="badge bg-white text-danger ms-1" style="font-size:.7rem;"><?= count($likedPosts) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link d-flex align-items-center gap-2" id="commented-tab-btn"
                data-bs-toggle="pill" data-bs-target="#commented-tab" type="button" role="tab">
                <i class="fa-regular fa-comment"></i> Commented
                <span class="badge bg-white text-primary ms-1" style="font-size:.7rem;"><?= count($commentedPosts) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="historyTabContent">

        <div class="tab-pane fade show active" id="liked-tab" role="tabpanel">
            <?php if (empty($likedPosts)): ?>
                <p class="text-muted" style="font-size:.9rem;">No liked posts yet.</p>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($likedPosts as $post):
                        $date = (new DateTime($post->getCreatedAt()))->format('M j, Y'); ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="post-card reveal h-100 p-4">
                                <span class="badge bg-danger mb-2" style="font-size:.7rem;">
                                    <i class="fa-solid fa-heart me-1"></i> Liked
                                </span>
                                <h3 class="post-title mt-2 mb-2"><?= htmlspecialchars($post->getTitle()) ?></h3>
                                <p class="post-excerpt text-secondary mb-3" style="font-size:.83rem">
                                    <?= htmlspecialchars($post->getExcerpt()) ?>…</p>
                                <div class="post-meta d-flex gap-2 align-items-center pt-3 mt-auto"
                                    style="font-size:.72rem; color:var(--muted)">
                                    <span><?= $date ?></span>
                                    <span class="ms-auto">
                                        <a href="SinglePost?action=read&post_id=<?= $post->getId() ?>"
                                            class="text-primary text-decoration-none" style="font-size:.75rem;">Read →</a>
                                    </span>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="commented-tab" role="tabpanel">
            <?php if (empty($commentedPosts)): ?>
                <p class="text-muted" style="font-size:.9rem;">No commented posts yet.</p>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($commentedPosts as $post):
                        $date = (new DateTime($post->getCreatedAt()))->format('M j, Y'); ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="post-card reveal h-100 p-4">
                                <span class="badge bg-primary mb-2" style="font-size:.7rem;">
                                    <i class="fa-regular fa-comment me-1"></i> Commented
                                </span>
                                <h3 class="post-title mt-2 mb-2"><?= htmlspecialchars($post->getTitle()) ?></h3>
                                <p class="post-excerpt text-secondary mb-3" style="font-size:.83rem">
                                    <?= htmlspecialchars($post->getExcerpt()) ?>…</p>
                                <div class="post-meta d-flex gap-2 align-items-center pt-3 mt-auto"
                                    style="font-size:.72rem; color:var(--muted)">
                                    <span><?= $date ?></span>
                                    <span class="ms-auto">
                                        <a href="SinglePost?action=read&post_id=<?= $post->getId() ?>"
                                            class="text-primary text-decoration-none" style="font-size:.75rem;">Read →</a>
                                    </span>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

<?php else: ?>
    <div class="col-12">
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <h5 class="card-title mb-3">No activity yet</h5>
                <p class="card-text text-muted mb-4">Posts you like or comment on will appear here.</p>
                <a href="<?= ROOT ?>news" class="btn btn-primary"
                    style="border-radius: var(--radius-card); padding: .5rem 1.5rem;">Explore News</a>
            </div>
        </div>
    </div>
<?php endif; ?>
