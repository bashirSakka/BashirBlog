<nav class="sidebar bg-dark d-flex flex-column py-3 px-0">

    <a href="/php_projects/Blog/" class="text-white text-decoration-none px-3 mb-3 fs-5 fw-bold">
        The<span class="text-primary">.</span>Blog
    </a>
    <hr class="border-secondary my-0 mb-3">

    <p class="text-uppercase text-secondary px-3 mb-1" style="font-size:.65rem;letter-spacing:1.5px;">Menu</p>

    <ul class="nav flex-column px-2 mb-auto" id="sidebarMenu">
        <li class="nav-item mb-1">
            <a href="overView" class="text-white-50 text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "overView") ? "active" : "" ?>"
                    data-target="overview">
                    <i class="fa-regular fa-house fa-sm text-primary"></i>
                    Overview
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="news" class="text-decoration-none">
                <div
                    class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "news") ? "active" : "" ?>">
                    <i class="fa-regular fa-newspaper fa-sm text-primary"></i> News
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="history" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "history") ? "active" : "" ?>"
                    data-target="history">
                    <i class="fa-regular fa-clock fa-sm text-primary"></i> History
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="saved" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "saved") ? "active" : "" ?>"
                    data-target="saved">
                    <i class="fa-solid fa-box-archive fa-sm text-primary"></i> Saved
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="profile" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "profile") ? "active" : "" ?>">
                    <i class="fa-regular fa-circle-user fa-sm text-primary"></i> Profile
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="settings" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "settings") ? "active" : "" ?>">
                    <i class="fa-solid fa-gear fa-sm text-primary"></i> Settings
                </div>
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="help" class="text-decoration-none">
                <div class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2 <?= ($_GET["url"] == "help") ? "active" : "" ?>">
                    <i class="fa-regular fa-circle-question fa-sm text-primary"></i> Help Center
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
            <div class="text-secondary" style="font-size:.72rem;"><?= htmlspecialchars($user->getSkills()) ?>
            </div>
        </div>
    </div>
    <div class="px-2">
        <a href="../Auth/logout.php" class="nav-btn nav-link text-white-50 d-flex align-items-center gap-2 px-3 py-2">
            <i class="fa-solid fa-right-to-bracket fa-sm text-danger"></i> Logout
        </a>
    </div>
</nav>