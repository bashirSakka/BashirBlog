<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The.Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=DM+Sans:wght@400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/global.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/single.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>

<body>

    <!-- NAV -->
    <nav class="navbar navbar-expand-md blog-nav position-sticky top-0">
        <div class="container">
            <a class="navbar-brand" href="home">
                <img src="../blog.jpg" class="header_icon" alt="Blog logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav gap-1">
                    <li class="nav-item"><a class="nav-link" href="overview">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="news">News</a></li>
                    <li class="nav-item"><a class="nav-link" href="about">About</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN -->
    <main class="single-wrapper">
        <div class="container single-container">

            <!-- Back button -->
            <a href="overview" class="btn-back mb-4 d-inline-flex align-items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                Back to posts
            </a>

            <!-- Post card -->
            <article class="post-card">
                <?= $post->genPost($post_id) ?>
            </article>

            <!-- Comments -->
            <?php include FILELOAD . 'components/comments_section.php'; ?>

        </div>
    </main>

    <button id="go-top" title="Back to top" aria-label="Back to top">
        <i class="ti ti-arrow-up"></i>
    </button>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/scripts.js"></script>
</body>

</html>