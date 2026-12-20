<?php if ($likedCount || $commentedCount): ?>
    <?php
    $tabs = [
        'liked' => ['Liked', 'ti-heart-filled', 'danger', $likedCount],
        'commented' => ['Commented', 'ti-message', 'primary', $commentedCount],
    ];
    [$label, $icon, $color] = $tabs[$tab];
    ?>
    <ul class="nav nav-pills mb-4 gap-1">
        <?php foreach ($tabs as $key => [$tabLabel, $tabIcon, $tabColor, $count]): ?>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2<?= $key === $tab ? ' active' : '' ?>"
                    href="history?tab=<?= $key ?>" <?= $key === $tab ? 'aria-current="page"' : '' ?>>
                    <i class="ti <?= $tabIcon ?>" aria-hidden="true"></i> <?= $tabLabel ?>
                    <span class="badge bg-white text-<?= $tabColor ?> ms-1" style="font-size:.7rem;"><?= $count ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php if (!$posts): ?>
        <p class="text-muted" style="font-size:.9rem;">No <?= $tab ?> posts yet.</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($posts as $post):
                $date = (new DateTime($post->getCreatedAt()))->format('M j, Y'); ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="post-card reveal h-100 p-4">
                        <span class="badge bg-<?= $color ?> mb-2" style="font-size:.7rem;">
                            <i class="ti <?= $icon ?> me-1" aria-hidden="true"></i> <?= $label ?>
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
        <?php
        [$pagePath, $filters] = ['history', ['tab' => $tab]];
        include FILELOAD . 'components/pagination.php';
        ?>
    <?php endif; ?>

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
