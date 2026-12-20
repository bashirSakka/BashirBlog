<!-- Mobile topbar (visible on < md) -->
<div class="mobile-topbar d-flex d-md-none align-items-center justify-content-between px-3 bg-body-secondary">
    <a href="<?= ROOT ?>" class="text-body text-decoration-none fs-5 fw-bold">
        The<span class="text-primary">.</span>Blog
    </a>
    <div class="d-flex align-items-center gap-2">
        <button class="theme-toggle-btn btn p-0 text-body no-outline" aria-label="Toggle theme">
            <i class="ti ti-sun fs-5"></i>
        </button>
        <button class="btn p-0 text-body" data-bs-toggle="offcanvas" data-bs-target="#mobileNav"
            aria-controls="mobileNav" aria-label="Open menu">
            <i class="ti ti-menu-2 fs-4"></i>
        </button>
    </div>
</div>

<!-- Mobile offcanvas nav -->
<div class="offcanvas offcanvas-start bg-body-secondary" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header border-bottom border">
        <span class="text-body fw-bold fs-5" id="mobileNavLabel">
            The<span class="text-primary">.</span>Blog
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-2 py-3 d-flex flex-column">
        <p class="text-uppercase text-body-secondary px-2 mb-1" style="font-size:.65rem;letter-spacing:1.5px;">Menu</p>
        <ul class="nav flex-column mb-auto">
            <?php if (($_SESSION['status'] ?? null) === 'admin'): ?>
                <li class="nav-item mb-1">
                    <a href="overview" class="text-decoration-none">
                        <div
                            class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "overview") ? "active" : "" ?>">
                            <i class="ti ti-home fs-5 text-primary"></i> Overview
                        </div>
                    </a>
                </li>
            <li class="nav-item mb-1">
                <a href="users" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "users") ? "active" : "" ?>">
                        <i class="ti ti-users fs-5 text-primary"></i> Users
                    </div>
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item mb-1">
                <a href="news" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "news") ? "active" : "" ?>">
                        <i class="ti ti-news fs-5 text-primary"></i> News
                    </div>
                </a>
            </li>
            <?php if ($user): ?>
            <li class="nav-item mb-1">
                <a href="history" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "history") ? "active" : "" ?>">
                        <i class="ti ti-clock fs-5 text-primary"></i> History
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="saved" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "saved") ? "active" : "" ?>">
                        <i class="ti ti-archive fs-5 text-primary"></i> Saved
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="profile" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "profile") ? "active" : "" ?>">
                        <i class="ti ti-user-circle fs-5 text-primary"></i> Profile
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="settings" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "settings") ? "active" : "" ?>">
                        <i class="ti ti-settings fs-5 text-primary"></i> Settings
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="help" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "help") ? "active" : "" ?>">
                        <i class="ti ti-help-circle fs-5 text-primary"></i> Help Center
                    </div>
                </a>
            </li>
            <?php else: ?>
                <li class="nav-item mb-1">
                    <a href="login" class="text-decoration-none">
                        <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2">
                            <i class="ti ti-login-2 fs-5 text-primary"></i> Log in
                        </div>
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="signUp" class="text-decoration-none">
                        <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2">
                            <i class="ti ti-user-plus fs-5 text-primary"></i> Sign up
                        </div>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
        <?php if ($user): ?>
        <hr class="border mt-auto mb-2">
        <div class="px-2 mb-3 d-flex align-items-center gap-2">
            <img src="<?= \Blog\Core\AvatarHelper::src($user) ?>" width="34" height="34"
                class="rounded-circle border object-fit-cover" alt="avatar">
            <div>
                <div class="text-body fw-semibold" style="font-size:.82rem;"><?= htmlspecialchars($user->getName()) ?>
                </div>
                <div class="text-body-secondary" style="font-size:.72rem;">
                    <?= htmlspecialchars($user->getProfession()) ?>
                </div>
            </div>
        </div>
        <div class="px-2">
            <a href="<?= ROOT ?>logout"
                class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2">
                <i class="ti ti-logout-2 text-danger fs-4"></i> Logout
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Desktop sidebar (hidden on mobile) -->
<nav class="sidebar bg-body-secondary d-none d-md-flex flex-column py-3 px-0">

    <a href="<?= ROOT ?>" class="text-body text-decoration-none px-3 mb-3 fs-5 fw-bold"
        style="font-family:var(--font-head);letter-spacing:-.3px;">
        The<span style="color:var(--blue-mid)">.</span>Blog
    </a>
    <hr class="border my-0 mb-3">

    <p class="text-uppercase text-body-secondary px-3 mb-1" style="font-size:.65rem;letter-spacing:1.5px;">Menu</p>

    <ul class="nav flex-column px-2 mb-auto" id="sidebarMenu">
        <?php if (($_SESSION['status'] ?? null) === 'admin'): ?>
            <li class="nav-item mb-1">
                <a href="overview" class="text-body-secondary text-decoration-none">
                    <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "overview") ? "active" : "" ?>"
                        data-target="overview">
                        <i class="ti ti-home fs-5 text-primary"></i>
                        Overview
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="users" class="text-decoration-none">
                    <div
                        class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "users") ? "active" : "" ?>">
                        <i class="ti ti-users fs-5 text-primary"></i> Users
                    </div>
                </a>
            </li>
        <?php endif; ?>
        <li class="nav-item mb-1">
            <a href="news" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "news") ? "active" : "" ?>">
                    <i class="ti ti-news fs-5 text-primary"></i> News
                </div>
            </a>
        </li>
        <?php if ($user): ?>
        <li class="nav-item mb-1">
            <a href="history" class="text-decoration-none">
                <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "history") ? "active" : "" ?>"
                    data-target="history">
                    <i class="ti ti-clock fs-5 text-primary"></i> History
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="saved" class="text-decoration-none">
                <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "saved") ? "active" : "" ?>"
                    data-target="saved">
                    <i class="ti ti-archive fs-5 text-primary"></i> Saved
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="profile" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "profile") ? "active" : "" ?>">
                    <i class="ti ti-user-circle fs-5 text-primary"></i> Profile
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="settings" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "settings") ? "active" : "" ?>">
                    <i class="ti ti-settings fs-5 text-primary"></i> Settings
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="help" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "help") ? "active" : "" ?>">
                    <i class="ti ti-help-circle fs-5 text-primary"></i> Help Center
                </div>
            </a>
        </li>
        <?php else: ?>
            <li class="nav-item mb-1">
                <a href="login" class="text-decoration-none">
                    <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2">
                        <i class="ti ti-login-2 fs-5 text-primary"></i> Log in
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="signUp" class="text-decoration-none">
                    <div class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2">
                        <i class="ti ti-user-plus fs-5 text-primary"></i> Sign up
                    </div>
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <hr class="border mt-3 mb-2">
    <div class="px-3 mb-2 d-flex align-items-center justify-content-between">
        <?php if ($user): ?>
        <div class="d-flex align-items-center gap-2">
            <img src="<?= \Blog\Core\AvatarHelper::src($user) ?>" width="34" height="34"
                class="rounded-circle border object-fit-cover" alt="avatar">
            <div>
                <div class="text-body fw-semibold" style="font-size:.82rem;">
                    <?= htmlspecialchars($user->getName()) ?>
                </div>
                <div class="text-body-secondary" style="font-size:.72rem;">
                    <?= htmlspecialchars($user->getProfession()) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <button class="theme-toggle-btn btn btn-sm p-1 text-body no-outline" aria-label="Toggle theme"
            title="Toggle theme">
            <i id="themeIcon" class="ti ti-sun fs-5"></i>
        </button>
    </div>
    <?php if ($user): ?>
    <div class="px-2">
        <a href="<?= ROOT ?>logout"
            class="nav-btn nav-link text-body-secondary d-flex align-items-center gap-2 px-3 py-2">
            <i class="ti ti-logout-2 text-danger fs-4"></i> Logout
        </a>
    </div>
    <?php endif; ?>
</nav>

<button id="go-top" title="Back to top" aria-label="Back to top">
    <i class="ti ti-arrow-up"></i>
</button>
<script src="<?= ROOT ?>src/public/assets/js/scripts.js"></script>