<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>News — The.Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/dashboard.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/cards.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/post_cards.css">

</head>

<body>
    <div class="d-flex">

        <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

        <div class="main-content flex-grow-1 p-4">

            <!-- Search bar -->
            <div class="bg-search d-flex justify-content-center align-items-center mb-4 p-3 rounded-3 fade-up">
                <div class="w-50">
                    <div class="search-bar d-flex align-items-center gap-2 px-3 py-2 rounded-3 border">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input class="w-100 border-0 bg-transparent" type="text"
                            placeholder="Search stories, topics, authors…">
                    </div>
                    <div class="filter-badges mt-3">
                        <?php foreach ($categories as $category): ?>
                                <span class="badge-filter"><?= htmlspecialchars($category->getName()) ?></span>
                        <?php endforeach; ?>


                    </div>
                </div>
            </div>

            <!-- Section header -->
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h5 class="fw-bold mb-0">Trending News</h5>
                <a href="#" class="text-muted small text-decoration-none">See all →</a>
            </div>

            <!-- Main grid -->
            <div class="row g-4">

                <!-- Posts column -->
                <div class="col-lg-6">
                    <div class="row g-4">
                        <?php $postModel->genPosts($isAdmin); ?>
                    </div>
                </div>

                <!-- Sidebar column -->
                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-3 position-sticky" style="top: 20px;">
                        <?php for ($i = 0; $i < 3; $i++): ?>
                                <div class="card border-0 shadow-sm">
                                    <div class="row g-0">
                                        <div class="col-4">
                                            <img src="<?= ROOT ?>src/public/img/blue_white_bg.jpg"
                                                class="img-fluid rounded-start h-100 object-fit-cover" alt="">
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body py-2 px-3 h-100 d-flex flex-column justify-content-between">
                                                <p class="card-text fw-medium mb-2" style="font-size:.9rem;">
                                                    Combination of food and sports in the modern era
                                                </p>
                                                <div class="d-flex align-items-center gap-1 text-muted"
                                                    style="font-size:.8rem;">
                                                    <i class="fa-solid fa-circle-user"></i>
                                                    <span>name</span>
                                                    <span>·</span>
                                                    <span class="badge bg-secondary bg-opacity-25 text-secondary"
                                                        style="font-size:.65rem;">category</span>
                                                    <span class="ms-auto">date</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php endfor; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="<?= ROOT ?>src/public/assets/js/observer.js"></script>
</body>

</html>