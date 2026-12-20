<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm email — The.Blog</title>
    <script>
    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/login.css">
    <meta name="referrer" content="no-referrer">
</head>

<body class="flex-center">
    <main class="page flex-center">
        <section class="card">
            <div class="card-side card-side--left">
                <div class="brand">
                    <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40'><rect rx='8' width='40' height='40' fill='%232572fc'/><text x='50%' y='55%' font-size='20' fill='white' font-family='Arial' text-anchor='middle' dominant-baseline='middle'>B</text></svg>"
                        alt="logo" class="logo">
                    <h1 class="brand-title">The.Blog</h1>
                </div>
                <h2 class="h">Address not confirmed</h2>
                <p class="lead"><?= !empty($taken)
                    ? 'Another account already uses that address, so yours was not changed.'
                    : 'This link is not valid or has expired. You can ask for a new one in Settings.' ?></p>
                <p class="small"><a class="link" href="<?= ROOT ?>settings">Go to Settings</a></p>
            </div>

            <div class="card-side card-side--right" aria-hidden="true">
                <div class="illustration">
                    <h3>Secure • Fast • Delightful</h3>
                    <p>Unified access, strong encryption, and delightful UX — all in one place.</p>
                </div>
            </div>
        </section>
        <footer class="credit">© <?= date('Y') ?> The.Blog — All rights reserved</footer>
    </main>
</body>

</html>
