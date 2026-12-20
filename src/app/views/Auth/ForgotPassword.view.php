<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot password — The.Blog</title>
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
                <h2 class="h">Forgot your password?</h2>
                <?php if (!empty($sent)): ?>
                    <p class="lead" role="status">If an account uses that address, we've sent it a link to choose a new
                        password. The link works for one hour. Check your spam folder if you don't see it.</p>
                <?php else: ?>
                <p class="lead">Enter your email address and we'll send you a link to choose a new one.</p>

                <form class="form" method="post" action="<?= ROOT ?>ForgotPassword">
                    <?= \Blog\Core\Csrf::field() ?>
                    <label class="label" for="email">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        placeholder="you@example.com" class="input">
                    <?php if (!empty($error)): ?>
                        <p role="alert"
                            style="color:#dc3545;background:#fef2f2;border:1px solid #fca5a5;border-radius:6px;padding:.5rem .75rem;font-size:.85rem;margin-bottom:.5rem;">
                            <?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <button type="submit" class="btn-primary">Send reset link</button>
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
