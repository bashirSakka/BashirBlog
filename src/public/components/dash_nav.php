<!-- Mobile topbar (visible on < md) -->
<div class="mobile-topbar d-flex d-md-none align-items-center justify-content-between px-3 bg-dark">
    <a href="<?= ROOT ?>" class="text-white text-decoration-none fs-5 fw-bold">
        The<span class="text-primary">.</span>Blog
    </a>
    <button class="btn p-0 text-white" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Open menu">
        <i class="ti ti-menu-2 fs-4"></i>
    </button>
</div>

<!-- Mobile offcanvas nav -->
<div class="offcanvas offcanvas-start bg-dark" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <span class="text-white fw-bold fs-5" id="mobileNavLabel">
            The<span class="text-primary">.</span>Blog
        </span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-2 py-3 d-flex flex-column">
        <p class="text-uppercase text-secondary px-2 mb-1" style="font-size:.65rem;letter-spacing:1.5px;">Menu</p>
        <ul class="nav flex-column mb-auto">
            <?php if ($_SESSION['status'] == 'admin'): ?>
                <li class="nav-item mb-1">
                    <a href="overview" class="text-decoration-none">
                        <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "overview") ? "active" : "" ?>">
                            <i class="ti ti-home fs-5 text-primary"></i> Overview
                        </div>
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item mb-1">
                <a href="news" class="text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "news") ? "active" : "" ?>">
                        <i class="ti ti-news fs-5 text-primary"></i> News
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="history" class="text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "history") ? "active" : "" ?>">
                        <i class="ti ti-clock fs-5 text-primary"></i> History
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="saved" class="text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "saved") ? "active" : "" ?>">
                        <i class="ti ti-archive fs-5 text-primary"></i> Saved
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="profile" class="text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "profile") ? "active" : "" ?>">
                        <i class="ti ti-user-circle fs-5 text-primary"></i> Profile
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="settings" class="text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "settings") ? "active" : "" ?>">
                        <i class="ti ti-settings fs-5 text-primary"></i> Settings
                    </div>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a href="help" class="text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "help") ? "active" : "" ?>">
                        <i class="ti ti-help-circle fs-5 text-primary"></i> Help Center
                    </div>
                </a>
            </li>
        </ul>
        <hr class="border-secondary mt-auto mb-2">
        <div class="px-2 mb-3 d-flex align-items-center gap-2">
            <img src="../../blog.jpg" width="34" height="34" class="rounded-circle border border-secondary object-fit-cover" alt="avatar">
            <div>
                <div class="text-white fw-semibold" style="font-size:.82rem;"><?= htmlspecialchars($user->getName()) ?></div>
                <div class="text-secondary" style="font-size:.72rem;"><?= htmlspecialchars($user->getProfession()) ?></div>
            </div>
        </div>
        <div class="px-2">
            <a href="Login" class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2">
                <i class="ti ti-logout-2 text-danger fs-4"></i> Logout
            </a>
        </div>
    </div>
</div>

<!-- Desktop sidebar (hidden on mobile) -->
<nav class="sidebar bg-dark d-none d-md-flex flex-column py-3 px-0">

    <a href="/php_projects/Blog/" class="text-white text-decoration-none px-3 mb-3 fs-5 fw-bold" style="font-family:var(--font-head);letter-spacing:-.3px;">
        The<span style="color:var(--blue-mid)">.</span>Blog
    </a>
    <hr class="border-secondary my-0 mb-3">

    <p class="text-uppercase text-secondary px-3 mb-1" style="font-size:.65rem;letter-spacing:1.5px;">Menu</p>

    <ul class="nav flex-column px-2 mb-auto" id="sidebarMenu">
        <?php if ($_SESSION['status'] == 'admin'): ?>
            <li class="nav-item mb-1">
                <a href="overview" class="text-white-50 text-decoration-none">
                    <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "overview") ? "active" : "" ?>"
                        data-target="overview">
                        <i class="ti ti-home fs-5 text-primary"></i>
                        Overview
                    </div>
                </a>
            </li>
        <?php endif; ?>
        <li class="nav-item mb-1">
            <a href="news" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "news") ? "active" : "" ?>">
                    <i class="ti ti-news fs-5 text-primary"></i> News
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="history" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "history") ? "active" : "" ?>"
                    data-target="history">
                    <i class="ti ti-clock fs-5 text-primary"></i> History
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="saved" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "saved") ? "active" : "" ?>"
                    data-target="saved">
                    <i class="ti ti-archive fs-5 text-primary"></i> Saved
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="profile" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "profile") ? "active" : "" ?>">
                    <i class="ti ti-user-circle fs-5 text-primary"></i> Profile
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="settings" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "settings") ? "active" : "" ?>">
                    <i class="ti ti-settings fs-5 text-primary"></i> Settings
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="help" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "help") ? "active" : "" ?>">
                    <i class="ti ti-help-circle fs-5 text-primary"></i> Help Center
                </div>
            </a>
        </li>
    </ul>

    <hr class="border-secondary mt-3 mb-2">
    <div class="px-3 mb-3 d-flex align-items-center gap-2">
        <img src="../../blog.jpg" width="34" height="34" class="rounded-circle border border-secondary object-fit-cover"
            alt="avatar">
        <div>
            <div class="text-white fw-semibold" style="font-size:.82rem;">
                <?= htmlspecialchars($user->getName()) ?>
            </div>
            <div class="text-secondary" style="font-size:.72rem;"><?= htmlspecialchars($user->getProfession()) ?>
            </div>
        </div>
    </div>
    <div class="px-2">
        <a href="Login" class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2">
            <i class="ti ti-logout-2 text-danger fs-4"></i> Logout
        </a>
    </div>
</nav>

<button id="go-top" title="Back to top" aria-label="Back to top">
    <i class="ti ti-arrow-up"></i>
</button>
<script src="<?= ROOT ?>src/public/assets/js/scripts.js"></script>
