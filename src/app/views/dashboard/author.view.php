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
                <div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-4">
                    <img src="<?= \Blog\Core\AvatarHelper::src($author) ?>" width="80" height="80"
                        class="rounded-circle border object-fit-cover flex-shrink-0" alt="">
                    <div>
                        <h1 class="h4 fw-bold mb-1">
                            <?= htmlspecialchars($author->getName()) ?>
                            <?php if ($author->getStatus() === 'admin'): ?>
                                <span class="badge bg-warning text-dark align-middle" style="font-size:.65rem;">Admin</span>
                            <?php endif; ?>
                        </h1>
                        <p class="text-body-secondary small mb-1">
                            <?= htmlspecialchars(implode(' · ', array_filter([$author->getProfession(), $pager->totalItems . ($pager->totalItems === 1 ? ' post' : ' posts')]))) ?>
                        </p>
                        <?php if ($author->getBio()): ?>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($author->getBio())) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="row g-4">
                            <?php if (!$posts): ?>
                                <p class="text-body-secondary">Nothing published yet.</p>
                            <?php endif; ?>
                            <?php $postModel->genPosts($isAdmin, $posts, ['author' => $author->getId()] + ($pager->page > 1 ? ['page' => $pager->page] : [])); ?>
                        </div>
                        <?php
                        [$pagePath, $filters] = ['Author', ['id' => $author->getId()]];
                        include FILELOAD . 'components/pagination.php';
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
