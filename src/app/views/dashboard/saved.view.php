<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Saved — The.Blog</title>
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
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h5 class="fw-bold mb-0">Saved Posts</h5>
            </div>
            <div class="row g-4">
                <?php include FILELOAD . '/components/saved_cards.php'; ?>
            </div>
            <?php
            $pagePath = 'saved';
            include FILELOAD . 'components/pagination.php';
            ?>
        </div>

    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/dashboard.js"></script>

    <script src="<?= ROOT ?>src/public/assets/js/observer.js"></script>
</body>

</html>