<?php
if (!empty($posts)) {
    foreach ($posts as $post):

        $category = $postModel->findById($post->getCategory_id(), 'category')[0]->name ?? 'Uncategorized';
        $author = $postModel->findById($post->getUser_id(), 'accounts')[0]->name ?? 'Unknown';

        $date = (new DateTime($post->getCreatedAt()))->format('M j, Y');
        ?>
        <div class="col-12 col-md-6 col-lg-4">

            <article class="post-card reveal h-100 p-4">
                <p class="post-category mb-2"><?= htmlspecialchars($category) ?></p>
                <h3 class="post-title mt-2 mb-2"><?= htmlspecialchars($post->getTitle()) ?></h3>
                <p class="text-body-secondary mb-3" style="font-size:.83rem">
                    <?= htmlspecialchars($post->getExcerpt()) ?>…</p>
                <div class="post-meta d-flex gap-2 align-items-center justify-content-between pt-3 mt-auto"
                    style="font-size:.72rem; color:var(--muted)">
                    <div class="">
                        <span><?= htmlspecialchars($author) ?></span>
                        <span class="post-meta-dot">·</span>
                        <span><?= $date ?></span>
                    </div>
                    <a href="SinglePost?action=read&post_id=<?= $post->getId() ?>"
                        class="text-primary text-decoration-none">Read <i class="ti ti-arrow-right"></i></a>
                </div>
            </article>

        </div>
    <?php endforeach;
} else { ?>
    <div class="col-12">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <h5 class="card-title mb-3">No saved posts yet</h5>
                    <p class="card-text text-muted mb-4">Start exploring and save your favorite posts to see them here.</p>
                    <a href="<?= ROOT ?>news" class="btn btn-primary"
                        style="border-radius: var(--radius-card); padding: .5rem 1.5rem; box-shadow: var(--shadow-btn); transition: var(--transition);">Explore
                        News</a>
                </div>
            </div>
        </div>
    <?php } ?>