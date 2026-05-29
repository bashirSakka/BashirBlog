<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Settings — The.Blog</title>
    <script>
    // Apply saved theme before paint to avoid flash
    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/dashboard.css">

</head>

<body>
    <div class="container-fluid p-0">
    <div class="row g-0">

        <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

        <div class="main-content col p-4">
            <div class="d-flex align-items-center border-bottom pb-2 mb-4">
                <h5 class="fw-bold mb-0">Settings</h5>
            </div>

            <?php
            $messages = [
                'category_created' => 'Category created successfully.',
                'admin_created' => 'Admin account created successfully.',
                'profile_updated' => 'Profile updated successfully.',
            ];
            if ($message && isset($messages[$message])): ?>
                        <div class="alert alert-success alert-dismissible fade show py-2 mb-4" role="alert">
                            <?= $messages[$message] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
            <?php endif; ?>

            <div class="accordion" id="settingsAccordion">

                <!-- Edit Profile -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#profileSection">
                            <i class="ti ti-user me-2 fs-5"></i> Edit Profile Info
                        </button>
                    </h2>
                    <div id="profileSection" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
                        <div class="accordion-body pt-2">
                            <form method="POST" action="<?= ROOT ?>settings">
                                <input type="hidden" name="action" value="update_profile">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Name</label>
                                        <input type="text" name="name" class="form-control form-control-sm"
                                            value="<?= htmlspecialchars($user->getName() ?? '') ?>">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">New Password <span
                                                class="text-muted fw-normal">(leave blank to keep
                                                current)</span></label>
                                        <input type="password" name="pass" class="form-control form-control-sm"
                                            placeholder="••••••••">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Bio</label>
                                        <textarea name="bio" class="form-control form-control-sm"
                                            rows="2"><?= htmlspecialchars($user->getBio() ?? '') ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Profession </label>
                                        <input type="text" name="profession" class="form-control form-control-sm"
                                            value="<?= htmlspecialchars($user->getProfession() ?? '') ?>">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm mt-3">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Theme -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#themeSection">
                            <i class="ti ti-palette me-2 fs-5"></i> Theme
                        </button>
                    </h2>
                    <div id="themeSection" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
                        <div class="accordion-body pt-2">
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="theme" id="themeLight"
                                        value="light">
                                    <label class="form-check-label small" for="themeLight">
                                        <i class="ti ti-sun me-1"></i> Light
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="theme" id="themeDark"
                                        value="dark">
                                    <label class="form-check-label small" for="themeDark">
                                        <i class="ti ti-moon me-1"></i> Dark
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($isAdmin): ?>

                            <!-- Create Category (admin) -->
                            <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#categorySection">
                                        <i class="ti ti-tag me-2 fs-5"></i> Create Category
                                        <span class="badge bg-warning text-dark ms-2" style="font-size:.65rem;">Admin</span>
                                    </button>
                                </h2>
                                <div id="categorySection" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
                                    <div class="accordion-body pt-2">
                                        <form method="POST" action="<?= ROOT ?>settings" class="d-flex gap-2 align-items-end">
                                            <input type="hidden" name="action" value="create_category">
                                            <div class="flex-grow-1">
                                                <label class="form-label small fw-semibold">Category Name</label>
                                                <input type="text" name="category_name" class="form-control form-control-sm"
                                                    placeholder="e.g. Technology" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm">Create</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Create Admin (admin) -->
                            <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#adminSection">
                                        <i class="ti ti-shield me-2 fs-5"></i> Create Admin Account
                                        <span class="badge bg-warning text-dark ms-2" style="font-size:.65rem;">Admin</span>
                                    </button>
                                </h2>
                                <div id="adminSection" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
                                    <div class="accordion-body pt-2">
                                        <form method="POST" action="<?= ROOT ?>settings">
                                            <input type="hidden" name="action" value="create_admin">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small fw-semibold">Name</label>
                                                    <input type="text" name="name" class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small fw-semibold">Email</label>
                                                    <input type="email" name="email" class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small fw-semibold">Password</label>
                                                    <input type="password" name="password" class="form-control form-control-sm"
                                                        required>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm mt-3">Create Admin</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                <?php endif; ?>

            </div>
        </div>

    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/dashboard.js"></script>
    <script>
    // Sync radio to saved theme
    const saved = localStorage.getItem('theme') || 'light';
    const radio = document.querySelector(`input[name="theme"][value="${saved}"]`);
    if (radio) radio.checked = true;

    document.querySelectorAll('input[name="theme"]').forEach(r => {
        r.addEventListener('change', () => {
            localStorage.setItem('theme', r.value);
            document.documentElement.setAttribute('data-bs-theme', r.value);
        });
    });
    </script>
</body>

</html>