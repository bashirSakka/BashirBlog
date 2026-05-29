<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Blog</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/landing.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:wght@400;500&display=swap"
        rel="stylesheet">


</head>

<body>

    <!-- ═══════════════════════════════ NAV ═══════════════════════════════ -->
    <nav class="navbar navbar-expand-lg sticky-top px-4 px-lg-5">
        <a class="nav-logo navbar-brand" href="/php_projects/Blog/">The<span>.</span>Blog</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-lg-4">
                <li class="nav-item"><a class="nav-link" href="#">Stories</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Technology</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Culture</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
            </ul>
            <a class="btn btn-gradient rounded-2 px-3 py-2 ms-lg-3 mt-3 mt-lg-0" href="Login">Sign
                In</a>
        </div>
    </nav>

    <!-- ═══════════════════════════════ HERO ═════════════════════════════ -->
    <section class="hero row g-0">

        <!-- Left: text -->
        <div class="col-lg-6 hero-text d-flex flex-column justify-content-center px-4 px-lg-5 py-5">
            <p class="hero-eyebrow mb-4">Est. 2024 &nbsp;·&nbsp; Ideas worth reading</p>
            <h1 class="hero-title mb-0">Words that<br><em>move</em><br>the world.</h1>
            <p class="hero-sub mt-3 text-secondary" style="max-width:420px">
                A curated space for long-form thinking, sharp opinions, and stories that stay with you.
            </p>
            <div class="hero-actions d-flex align-items-center gap-3 mt-4">
                <a class="btn btn-gradient rounded-2 px-4 py-2" href="Login">Start Writing</a>
                <a class="btn-ghost-link" href="#">Browse all posts →</a>
            </div>
        </div>

        <!-- Right: feature -->
        <div class="col-lg-6 hero-feature d-flex flex-column justify-content-end p-4 p-lg-5">
            <div class="hero-feature-bg"></div>
            <div class="hero-feature-inner">
                <span class="feature-tag d-inline-block mb-3">Featured</span>
                <h2 class="feature-title mb-3">The quiet revolution happening inside your browser</h2>
                <div class="d-flex gap-3 align-items-center" style="font-size:.78rem; color:var(--muted)">
                    <span>By Alex Mercer</span>
                    <span class="post-meta-dot">·</span>
                    <span>8 min read</span>
                    <span class="post-meta-dot">·</span>
                    <span>March 2024</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════ POSTS ════════════════════════════ -->
    <section class="py-5 px-4 px-lg-5">

        <div class="section-header d-flex align-items-baseline justify-content-between pb-2 mb-4">
            <h2 class="section-title mb-0">Latest Stories</h2>
            <a class="section-link" href="#">View all →</a>
        </div>

        <div class="row g-4">
        </div>
    </section>

    <!-- ═══════════════════════════════ CATEGORIES ════════════════════════ -->
    <div class="categories-strip reveal d-flex flex-column flex-md-row py-5 px-4 px-lg-5">
        <?php
        $cats = [
            ['num' => '01', 'name' => 'Technology', 'count' => '24 articles'],
            ['num' => '02', 'name' => 'Culture', 'count' => '18 articles'],
            ['num' => '03', 'name' => 'Design', 'count' => '12 articles'],
            ['num' => '04', 'name' => 'Philosophy', 'count' => '9 articles'],
            ['num' => '05', 'name' => 'Science', 'count' => '15 articles'],
        ];
        foreach ($cats as $c): ?>
            <div class="category-item flex-fill p-4">
                <div class="category-num mb-2"><?= $c['num'] ?></div>
                <div class="category-name mb-1"><?= $c['name'] ?></div>
                <div class="category-count"><?= $c['count'] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ═══════════════════════════════ NEWSLETTER ════════════════════════ -->
    <section class="reveal border-top py-5 px-4 px-lg-5" style="border-color:var(--rule)!important">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <h2 class="font-sora fw-bold mb-3" style="font-size:2.2rem;letter-spacing:-1px;line-height:1.1">
                    Never miss a story worth reading.
                </h2>
                <p class="text-secondary" style="font-size:.88rem">
                    Join 4,000+ curious minds getting the best posts delivered every Tuesday morning.
                    No spam. Unsubscribe anytime.
                </p>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-column gap-3">
                    <input class="newsletter-input form-control py-2 px-3" type="text" placeholder="Your name">
                    <input class="newsletter-input form-control py-2 px-3" type="email" placeholder="your@email.com">
                    <button class="btn btn-gradient rounded-2 px-4 py-2 align-self-start">Subscribe →</button>
                    <p class="mb-0 text-secondary" style="font-size:.72rem">We respect your privacy. No tracking, no
                        ads.</p>
                </div>
            </div>
        </div>
        <script src="<?= ROOT ?>src/public/assets/js/observer.js"></script>
</body>

</html>