<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include FILELOAD . 'components/head_meta.php'; ?>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=DM+Sans:wght@400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/global.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/single.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>

<body>

    <!-- MAIN -->
    <main class="single-wrapper">
        <div class="container single-container">

            <!-- Back button -->
            <a href="<?= ROOT ?>news" class="btn-back mb-4 d-inline-flex align-items-center gap-2">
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
            <?php if (!$isDraft) {
                include FILELOAD . 'components/comments_section.php';
            } ?>

        </div>
    </main>

    <button id="go-top" title="Back to top" aria-label="Back to top">
        <i class="ti ti-arrow-up"></i>
    </button>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/scripts.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/share.js"></script>
</body>

</html>