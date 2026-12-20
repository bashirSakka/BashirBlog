<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — The.Blog</title>
    <script>
    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/login.css">
</head>

<body class="flex-center">

    <?php
    $toasts = [
        'account_created' => 'Account created! You can now sign in.',
        'verify_email' => 'Account created! Check your email for a link to confirm your address.',
        'email_verified' => 'Email address confirmed. Thank you!',
        'account_deleted' => 'Your account and everything in it has been deleted.',
        'password_reset' => 'Password changed! You can now sign in.',
    ];
    $toastText = is_string($toast ?? null) ? ($toasts[$toast] ?? null) : null;
    ?>
    <?php if ($toastText): ?>
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
            <div id="signupToast" class="toast align-items-center text-bg-success border-0" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body fw-semibold">
                        <?= $toastText ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <main class="page flex-center">
        <section class="card">
            <div class="card-side card-side--left">
                <div class="brand">
                    <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40'><rect rx='8' width='40' height='40' fill='%232572fc'/><text x='50%' y='55%' font-size='20' fill='white' font-family='Arial' text-anchor='middle' dominant-baseline='middle'>B</text></svg>"
                        alt="logo" class="logo">
                    <h1 class="brand-title">The.Blog</h1>
                </div>
                <h2 class="h">Welcome back</h2>
                <p class="lead">Sign in to continue to your dashboard. Fast, secure, and beautiful.</p>

                <form id="loginForm" class="form" action="#" method="post" novalidate>
                    <?= \Blog\Core\Csrf::field() ?>
                    <label class="label" for="email">Email address</label>
                    <input id="email" name="user" type="text" inputmode="text" autocomplete="text" required
                        placeholder="joe" class="input">

                    <label class="label" for="password">Password</label>
                    <div class="password-wrap">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            placeholder="Enter your password" class="input input--password">
                        <button type="button" class="btn-toggle" id="togglePassword" aria-label="Show password"
                            onclick="togglePass()">Show</button>
                    </div>

                    <div class="row">
                        <label class="checkbox">
                            <input name="remember" type="checkbox" value="1" <?= isset($_POST['remember']) ? 'checked' : '' ?>>
                            <span>Remember me</span>
                        </label>

                        <a class="link" href="<?= ROOT ?>ForgotPassword">Forgot password?</a>
                    </div>

                    <?php if (!empty($error)): ?>
                        <p
                            style="color:#dc3545;background:#fef2f2;border:1px solid #fca5a5;border-radius:6px;padding:.5rem .75rem;font-size:.85rem;margin-bottom:.5rem;">
                            <?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <button type="submit" name="login" class="btn-primary">Sign In</button>

                    <div class="divider"><span>or</span></div>



                    <p class="small">Don't have an account? <a class="link" href="SignUp">Create
                            account</a></p>
                </form>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    <?php if ($toastText): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('signupToast');
            if (el) bootstrap.Toast.getOrCreateInstance(el, {
                delay: 4000
            }).show();
        });
    <?php endif; ?>

    function togglePass() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        toggleButton.textContent = type === 'password' ? 'Show' : 'Hide';
    }
    </script>
</body>

</html>