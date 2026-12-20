<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $meta = [
        'title' => null,
        'description' => 'A curated space for long-form thinking, sharp opinions, and stories that stay with you.',
        'url' => ROOT,
    ];
    include FILELOAD . 'components/head_meta.php';
    ?>
    <script>
    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/landing.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:wght@400;500&display=swap"
        rel="stylesheet">


</head>

<body>



    <!-- ═══════════════════════════════ HERO ═════════════════════════════ -->
    <section class="landing-hero flex-center flex-column text-center">
        <p class="hero-eyebrow mb-4">Est. 2024 &nbsp;·&nbsp; Ideas worth reading</p>
        <h1 class="hero-title mb-0">Words that<br><em>move</em><br>the world.</h1>
        <p class="hero-sub mt-3 text-secondary mx-auto" style="max-width:420px">
            A curated space for long-form thinking, sharp opinions, and stories that stay with you.
        </p>
        <a class="btn btn-gradient rounded-2 px-5 py-2 mt-4 fs-6" href="Login">Start Writing</a>
        <a class="mt-3 text-secondary" href="news">or start reading</a>
    </section>
</body>

</html>