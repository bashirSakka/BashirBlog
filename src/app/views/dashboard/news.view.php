<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <?php include FILELOAD . 'components/head_meta.php'; ?>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/dashboard.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/cards.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/post_cards.css">

</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0">

            <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

            <div class="main-content col p-4">

                <?php include FILELOAD . 'components/verify_banner.php'; ?>

                <!-- Search bar -->
                <div class="bg-search my-5 d-flex justify-content-center align-items-center mb-4 p-3 rounded-3 fade-up">
                    <div class="w-50">
                        <form method="GET" action="<?= ROOT ?>news">
                            <?php if ($categoryId): ?>
                                <input type="hidden" name="category" value="<?= $categoryId ?>">
                            <?php endif; ?>
                            <div class="search-bar d-flex align-items-center gap-2 px-3 py-2 rounded-3 border">
                                <i class="ti ti-search"></i>
                                <input class="w-100 border-0 bg-transparent no-outline" type="text" name="q"
                                    placeholder="Search stories, topics, authors…"
                                    value="<?= htmlspecialchars($searchQuery) ?>">
                            </div>
                        </form>
                        <div class="filter-scroll-wrap mt-3">
                            <div class="filter-badges" id="filterBadges">
                                <?php $searchOnly = array_filter(['q' => $searchQuery]); ?>
                                <a class="badge-filter text-decoration-none<?= $categoryId ? '' : ' active' ?>" draggable="false"
                                    href="news<?= $searchOnly ? '?' . htmlspecialchars(http_build_query($searchOnly)) : '' ?>">All</a>
                                <?php foreach ($categories as $category): ?>
                                        <a class="badge-filter text-decoration-none<?= (int) $category->getId() === $categoryId ? ' active' : '' ?>" draggable="false"
                                            href="news?<?= htmlspecialchars(http_build_query(['category' => $category->getId()] + $searchOnly)) ?>">
                                            <?= htmlspecialchars($category->getName()) ?>
                                        </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section header -->
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                    <h5 class="fw-bold mb-0">Trending News</h5>
                    <?php if ($user): ?>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#writePostModal">
                            <i class="ti ti-pencil-plus me-1"></i>Write Post
                        </button>
                    <?php else: ?>
                        <a class="btn btn-primary btn-sm" href="<?= ROOT ?>login">
                            <i class="ti ti-pencil-plus me-1"></i>Log in to write
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Main grid -->
                <div class="row g-4">

                    <!-- Posts column -->
                    <div class="col-lg-6">
                        <div class="row g-4">
                            <?php if (!$posts): ?>
                                <p class="text-muted">
                                    <?php if ($searchQuery !== ''): ?>
                                        No stories, topics or authors match “<?= htmlspecialchars($searchQuery) ?>”.
                                        <a href="<?= ROOT ?>news">Show all posts</a>
                                    <?php else: ?>
                                        No posts found.
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                            <?php $postModel->genPosts($isAdmin, $posts, $feedQuery); ?>
                        </div>
                        <?php include FILELOAD . 'components/pagination.php'; ?>
                    </div>

                    <!-- Sidebar column — Trending -->
                    <div class="col-lg-6">
                        <h6 class="fw-bold text-muted text-uppercase mb-3"
                            style="font-size:.7rem;letter-spacing:1.2px;">
                            <i class="ti ti-flame me-1 text-danger"></i> Trending this week
                        </h6>
                        <div class="d-flex flex-column gap-3 position-sticky" style="top: 20px;">
                            <?php if (empty($trending)): ?>
                                    <p class="text-muted small">No trending posts yet.</p>
                            <?php else: ?>
                                    <?php foreach ($trending as $t): ?>
                                            <a href="SinglePost?action=read&post_id=<?= $t->getId() ?>"
                                                class="text-decoration-none text-dark">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="row g-0">
                                                        <div class="col-4 overflow-hidden ">
                                                            <img src="<?= ROOT ?>src/public/Posts/<?= htmlspecialchars($t->getImgName()) ?>"
                                                                class="img-fluid rounded-start object-fit-cover"
                                                                style="width: 164px; height: 92px;" alt="">
                                                        </div>
                                                        <div class="col-8">
                                                            <div
                                                                class="card-body py-2 px-3 h-100 d-flex flex-column justify-content-between">
                                                                <p class="card-text fw-medium mb-2" style="font-size:.9rem;">
                                                                    <?= htmlspecialchars($t->getTitle()) ?>
                                                                </p>
                                                                <div class="d-flex align-items-center gap-1 text-muted"
                                                                    style="font-size:.8rem;">
                                                                    <img src="<?= \Blog\Core\AvatarHelper::fromRaw($t->author_avatar ?? null, $t->author_avatar_style ?? null) ?>"
                                                                        width="18" height="18" class="rounded-circle object-fit-cover" alt="">
                                                                    <span><?= htmlspecialchars($t->author_name ?? 'Unknown') ?></span>
                                                                    <span>·</span>
                                                                    <span class="badge bg-secondary bg-opacity-25 text-secondary"
                                                                        style="font-size:.65rem;">
                                                                        <?= htmlspecialchars($t->category_name ?? '') ?>
                                                                    </span>
                                                                    <span
                                                                        class="ms-auto"><?= (new DateTime($t->getCreatedAt()))->format('M j') ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                    <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php if ($user): ?>
    <!-- Write Post Modal -->
    <div class="modal fade" id="writePostModal" tabindex="-1" aria-labelledby="writePostModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="writePostModalLabel">Create a New Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($postError)): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($postError) ?></div>
                            <script>
                                window.addEventListener('load', function () {
                                    bootstrap.Modal.getOrCreateInstance(document.getElementById('writePostModal')).show();
                                });
                            </script>
                    <?php endif; ?>
                    <form class="row g-3" enctype="multipart/form-data" method="post" action="">
                        <?= \Blog\Core\Csrf::field() ?>
                        <div class="col-12">
                            <input type="text" name="title" class="form-control" placeholder="Post Title" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" name="category_id" required>
                                <option value="" selected disabled>Category</option>
                                <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->getId() ?>"><?= htmlspecialchars($category->getName()) ?>
                                        </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Author"
                                value="<?= htmlspecialchars($user->getName()) ?>" readonly>
                        </div>
                        <div class="col-12">
                            <textarea name="excerpt" class="form-control" rows="2"
                                placeholder="Short excerpt (optional)"></textarea>
                        </div>
                        <div class="col-12">
                            <textarea name="body" class="form-control" rows="6" placeholder="Full content (Markdown supported)" data-markdown
                                required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold mb-1">Cover Image</label>
                            <input type="file" name="img" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="post_blog" value="draft" class="btn btn-outline-primary">Save draft</button>
                            <button type="submit" name="post_blog" value="publish" class="btn btn-primary">Publish Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="<?= ROOT ?>src/public/assets/js/editor.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/observer.js"></script>
    <script>
    (function() {
        const row = document.getElementById('filterBadges');
        const THRESHOLD = 5;
        let isDown = false,
            hasDragged = false,
            startX, scrollLeft;

        row.addEventListener('mousedown', e => {
            isDown = true;
            hasDragged = false;
            startX = e.pageX;
            scrollLeft = row.scrollLeft;
        });
        row.addEventListener('mouseleave', () => {
            isDown = false;
            row.style.cursor = '';
        });
        row.addEventListener('mouseup', () => {
            isDown = false;
            row.style.cursor = '';
        });
        row.addEventListener('mousemove', e => {
            if (!isDown) return;
            const dx = e.pageX - startX;
            if (!hasDragged && Math.abs(dx) < THRESHOLD) return;
            hasDragged = true;
            e.preventDefault();
            row.style.cursor = 'grabbing';
            row.scrollLeft = scrollLeft - dx;
        });
        row.addEventListener('click', e => {
            if (hasDragged) e.preventDefault(); // a drag is not a click on the category
        }, true);
    })();
    </script>
</body>

</html>