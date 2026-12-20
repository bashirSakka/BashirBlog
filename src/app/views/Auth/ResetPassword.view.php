<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose a new password — The.Blog</title>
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
                <?php if (!$link): ?>
                <h2 class="h">This link no longer works</h2>
                <p class="lead">Reset links work once and expire after an hour.</p>
                <p><a class="link" href="<?= ROOT ?>ForgotPassword">Request a new link</a></p>
                <?php else: ?>
                <h2 class="h">Choose a new password</h2>
                <p class="lead">Use at least 8 characters.</p>

                <form class="form" method="post" action="<?= ROOT ?>ResetPassword">
                    <?= \Blog\Core\Csrf::field() ?>
                    <?php foreach ($link as $field => $value): ?>
                        <input type="hidden" name="<?= $field ?>" value="<?= htmlspecialchars($value) ?>">
                    <?php endforeach; ?>
                    <label class="label" for="password">New password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required
                        class="input">
                    <label class="label" for="password_confirm">Repeat new password</label>
                    <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password"
                        minlength="8" required class="input">
                    <?php if (!empty($error)): ?>
                        <p role="alert"
                            style="color:#dc3545;background:#fef2f2;border:1px solid #fca5a5;border-radius:6px;padding:.5rem .75rem;font-size:.85rem;margin-bottom:.5rem;">
                            <?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <button type="submit" class="btn-primary">Change password</button>
                </form>
                <?php endif; ?>
                <p class="small"><a class="link" href="<?= ROOT ?>Login">Back to sign in</a></p>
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
