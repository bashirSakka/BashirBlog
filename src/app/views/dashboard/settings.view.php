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
                    'category_updated' => 'Category renamed successfully.',
                    'category_deleted' => 'Category deleted successfully.',
                    'admin_created' => 'Admin account created successfully.',
                    'profile_updated' => 'Profile updated successfully.',
                    'avatar_updated' => 'Avatar updated successfully.',
                    'email_updated' => 'Email address updated successfully.',
                    'email_verified' => 'Email address confirmed. Thank you!',
                    'email_link_sent' => 'Almost done. Open the link we sent to the new address to confirm it.',
                    'verify_sent' => 'We sent you a new link. Check your spam folder if you don\'t see it.',
                ];
                $errors = [
                    'avatar_invalid' => 'Invalid image. Please upload a JPG, PNG, GIF or WebP file under 2 MB.',
                    'category_invalid' => 'Please enter a category name of up to 100 characters.',
                    'category_exists' => 'Nothing was saved. That category already exists.',
                    'category_in_use' => 'Category not deleted. It still has posts, so choose a category to move them to.',
                    'admin_invalid' => 'Admin not created. Enter a name, a valid email and a password of at least 8 characters.',
                    'admin_exists' => 'Admin not created. That name or email is already taken.',
                    'name_taken' => 'Nothing was saved. That name is already taken.',
                    'profile_too_long' => 'Nothing was saved. Names can have up to 50 characters, professions 100 and bios 225.',
                    'verify_needed' => 'Please confirm your email address before posting or commenting.',
                    'email_invalid' => 'Email not changed. Please enter a valid address of up to 50 characters.',
                    'email_taken' => 'Email not changed. Another account already uses that address.',
                    'email_wrong_password' => 'Email not changed. Your current password is incorrect.',
                    'email_blocked' => 'Too many wrong passwords. Please try again in 15 minutes.',
                    'email_limit' => 'Too many emails requested. Please try again in 15 minutes.',
                    'email_failed' => 'The email could not be sent. Please try again later.',
                    'delete_wrong_password' => 'Account not deleted. Your password is incorrect.',
                    'delete_blocked' => 'Too many wrong passwords. Please try again in 15 minutes.',
                    'delete_last_admin' => 'Account not deleted. You are the only admin, so make someone else an admin first.',
                    'password_wrong' => 'Nothing was saved. Your current password is incorrect.',
                    'password_short' => 'Nothing was saved. The new password must be at least 8 characters.',
                ];
                $message = is_string($message) ? $message : null;
                if ($message && isset($errors[$message])): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2 mb-4" role="alert">
                            <?= $errors[$message] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                <?php endif;
                if ($message && isset($messages[$message])): ?>
                        <div class="alert alert-success alert-dismissible fade show py-2 mb-4" role="alert">
                            <?= $messages[$message] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                <?php endif; ?>

                <?php include FILELOAD . 'components/verify_banner.php'; ?>

                <div class="accordion" id="settingsAccordion">

                    <!-- Profile Picture -->
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button"
                                data-bs-toggle="collapse" data-bs-target="#avatarSection">
                                <i class="ti ti-user-circle me-2 fs-5"></i> Profile Picture
                            </button>
                        </h2>
                        <div id="avatarSection" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
                            <div class="accordion-body pt-3">

                                <!-- Current avatar preview -->
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <img src="<?= \Blog\Core\AvatarHelper::src($user) ?>" width="64" height="64"
                                        class="rounded-circle border object-fit-cover" alt="avatar">
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($user->getName()) ?></div>
                                        <small class="text-muted"><?= $user->getAvatar() ? 'Custom photo' : 'Generated avatar' ?></small>
                                    </div>
                                </div>

                                <!-- Option 1: DiceBear variants -->
                                <p class="small fw-semibold mb-2">Choose a generated avatar</p>
                                <form method="POST" action="<?= ROOT ?>settings">
                                    <?= \Blog\Core\Csrf::field() ?>
                                    <input type="hidden" name="action" value="update_avatar_style">
                                    <input type="hidden" name="avatar_style" id="selectedStyle"
                                        value="<?= htmlspecialchars($user->getAvatarStyle() ?? 'v1') ?>">
                                    <div class="d-flex flex-wrap gap-3 mb-3">
                                        <?php foreach (\Blog\Core\AvatarHelper::VARIANTS as $i => $seed): ?>
                                            <?php $active = ($user->getAvatarStyle() ?? 'v1') === $seed && !$user->getAvatar(); ?>
                                            <div class="avatar-style-card text-center p-2 rounded-3 border <?= $active ? 'border-primary bg-primary bg-opacity-10' : 'border-light' ?>"
                                                onclick="selectStyle('<?= $seed ?>', this)"
                                                style="cursor:pointer;transition:.15s;width:80px;">
                                                <img src="<?= \Blog\Core\AvatarHelper::generate($seed) ?>"
                                                    width="52" height="52" class="rounded-circle d-block mx-auto mb-1" alt="Avatar <?= $i + 1 ?>">
                                                <div style="font-size:.65rem;color:#6c757d;">
                                                    <?= $active ? '<i class="ti ti-circle-check text-primary"></i>' : ('Avatar ' . ($i + 1)) ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Use this avatar</button>
                                </form>

                                <hr class="my-3">

                                <!-- Option 2: Upload photo -->
                                <p class="small fw-semibold mb-2">Or upload your own photo</p>
                                <form method="POST" action="<?= ROOT ?>settings" enctype="multipart/form-data"
                                    class="d-flex gap-2 align-items-end">
                                    <?= \Blog\Core\Csrf::field() ?>
                                    <input type="hidden" name="action" value="update_avatar">
                                    <div class="flex-grow-1">
                                        <input type="file" name="avatar" class="form-control form-control-sm"
                                            accept="image/*" required>
                                        <div class="form-text">JPG, PNG, WebP — max 2 MB</div>
                                    </div>
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Upload</button>
                                </form>

                            </div>
                        </div>
                    </div>

                    <!-- Edit Profile -->
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button"
                                data-bs-toggle="collapse" data-bs-target="#profileSection">
                                <i class="ti ti-user me-2 fs-5"></i> Edit Profile Info
                            </button>
                        </h2>
                        <div id="profileSection" class="accordion-collapse collapse"
                            data-bs-parent="#settingsAccordion">
                            <div class="accordion-body pt-2">
                                <form method="POST" action="<?= ROOT ?>settings">
                                    <?= \Blog\Core\Csrf::field() ?>
                                    <input type="hidden" name="action" value="update_profile">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-semibold">Name</label>
                                            <input type="text" name="name" class="form-control form-control-sm" maxlength="50"
                                                value="<?= htmlspecialchars($user->getName() ?? '') ?>">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-semibold">New Password <span
                                                    class="text-muted fw-normal">(leave blank to keep
                                                    current)</span></label>
                                            <input type="password" name="pass" class="form-control form-control-sm"
                                                placeholder="••••••••" minlength="8" autocomplete="new-password">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-semibold">Current Password <span
                                                    class="text-muted fw-normal">(only needed to change
                                                    it)</span></label>
                                            <input type="password" name="current_pass" class="form-control form-control-sm"
                                                autocomplete="current-password">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Bio</label>
                                            <textarea name="bio" class="form-control form-control-sm" maxlength="225"
                                                rows="2"><?= htmlspecialchars($user->getBio() ?? '') ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Profession </label>
                                            <input type="text" name="profession" class="form-control form-control-sm" maxlength="100"
                                                value="<?= htmlspecialchars($user->getProfession() ?? '') ?>">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save Changes</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php $emailOpen = $message && str_starts_with($message, 'email_') && isset($errors[$message]); ?>
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $emailOpen ? '' : 'collapsed' ?> fw-semibold" type="button"
                                data-bs-toggle="collapse" data-bs-target="#emailSection">
                                <i class="ti ti-mail me-2 fs-5"></i> Email Address
                            </button>
                        </h2>
                        <div id="emailSection" class="accordion-collapse collapse <?= $emailOpen ? 'show' : '' ?>"
                            data-bs-parent="#settingsAccordion">
                            <div class="accordion-body pt-2">
                                <p class="small text-muted">You sign in with <strong><?= htmlspecialchars($user->getEmail()) ?></strong>.</p>
                                <form method="POST" action="<?= ROOT ?>account" class="row g-3">
                                    <?= \Blog\Core\Csrf::field() ?>
                                    <input type="hidden" name="action" value="change_email">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold" for="newEmail">New email address</label>
                                        <input type="email" name="email" id="newEmail" class="form-control form-control-sm"
                                            maxlength="50" autocomplete="email" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold" for="emailPass">Current password</label>
                                        <input type="password" name="current_pass" id="emailPass" class="form-control form-control-sm"
                                            autocomplete="current-password" required>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-sm">Change Email</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php if ($isAdmin): ?>

                            <!-- Categories (admin) -->
                            <?php $categoriesOpen = is_string($message) && str_starts_with($message, 'category_'); ?>
                            <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?= $categoriesOpen ? '' : 'collapsed' ?> fw-semibold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#categorySection">
                                        <i class="ti ti-tag me-2 fs-5"></i> Categories
                                        <span class="badge bg-warning text-dark ms-2" style="font-size:.65rem;">Admin</span>
                                    </button>
                                </h2>
                                <div id="categorySection" class="accordion-collapse collapse <?= $categoriesOpen ? 'show' : '' ?>"
                                    data-bs-parent="#settingsAccordion">
                                    <div class="accordion-body pt-2">
                                        <form method="POST" action="<?= ROOT ?>settings" class="d-flex gap-2 align-items-end">
                                            <?= \Blog\Core\Csrf::field() ?>
                                            <input type="hidden" name="action" value="create_category">
                                            <div class="flex-grow-1">
                                                <label class="form-label small fw-semibold" for="newCategory">New category</label>
                                                <input type="text" name="category_name" id="newCategory" class="form-control form-control-sm"
                                                    placeholder="e.g. Technology" maxlength="100" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm">Create</button>
                                        </form>

                                        <?php if ($categories): ?>
                                            <ul class="list-group list-group-flush mt-3">
                                                <?php foreach ($categories as $category): ?>
                                                    <?php
                                                    $postCount = (int) $category->post_count;
                                                    $categoryName = htmlspecialchars($category->getName());
                                                    ?>
                                                    <li class="list-group-item px-0 d-flex flex-wrap gap-2 align-items-center">
                                                        <form method="POST" action="<?= ROOT ?>settings" class="d-flex gap-2 flex-grow-1">
                                                            <?= \Blog\Core\Csrf::field() ?>
                                                            <input type="hidden" name="action" value="update_category">
                                                            <input type="hidden" name="category_id" value="<?= $category->getId() ?>">
                                                            <input type="text" name="category_name" class="form-control form-control-sm"
                                                                value="<?= $categoryName ?>" aria-label="Name of <?= $categoryName ?>"
                                                                maxlength="100" required>
                                                            <button type="submit" class="btn btn-outline-primary btn-sm">Rename</button>
                                                        </form>
                                                        <small class="text-muted text-nowrap"><?= $postCount . ($postCount === 1 ? ' post' : ' posts') ?></small>
                                                        <?php if ($postCount && count($categories) === 1): ?>
                                                            <small class="text-muted">Add another category before deleting this one.</small>
                                                        <?php else: ?>
                                                            <form method="POST" action="<?= ROOT ?>settings" class="d-flex gap-2"
                                                                data-confirm="Delete the category “<?= $categoryName ?>”?"
                                                                onsubmit="return confirm(this.dataset.confirm)">
                                                                <?= \Blog\Core\Csrf::field() ?>
                                                                <input type="hidden" name="action" value="delete_category">
                                                                <input type="hidden" name="category_id" value="<?= $category->getId() ?>">
                                                                <?php if ($postCount): ?>
                                                                    <select name="move_to" class="form-select form-select-sm"
                                                                        aria-label="Where to move the posts in <?= $categoryName ?>" required>
                                                                        <option value="">Move posts to…</option>
                                                                        <?php foreach ($categories as $target): ?>
                                                                            <?php if ($target->getId() !== $category->getId()): ?>
                                                                                <option value="<?= $target->getId() ?>"><?= htmlspecialchars($target->getName()) ?></option>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                <?php endif; ?>
                                                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Create Admin (admin) -->
                            <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-semibold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#adminSection">
                                        <i class="ti ti-shield me-2 fs-5"></i> Create Admin Account
                                        <span class="badge bg-warning text-dark ms-2" style="font-size:.65rem;">Admin</span>
                                    </button>
                                </h2>
                                <div id="adminSection" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
                                    <div class="accordion-body pt-2">
                                        <form method="POST" action="<?= ROOT ?>settings">
                                            <?= \Blog\Core\Csrf::field() ?>
                                            <input type="hidden" name="action" value="create_admin">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small fw-semibold">Name</label>
                                                    <input type="text" name="name" class="form-control form-control-sm" maxlength="50"
                                                        required>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small fw-semibold">Email</label>
                                                    <input type="email" name="email" class="form-control form-control-sm" maxlength="50"
                                                        required>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small fw-semibold">Password</label>
                                                    <input type="password" name="password" class="form-control form-control-sm"
                                                        minlength="8" autocomplete="new-password" required>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm mt-3">Create Admin</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                    <?php endif; ?>

                    <?php $deleteOpen = $message && str_starts_with($message, 'delete_'); ?>
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $deleteOpen ? '' : 'collapsed' ?> fw-semibold text-danger" type="button"
                                data-bs-toggle="collapse" data-bs-target="#deleteSection">
                                <i class="ti ti-trash me-2 fs-5"></i> Delete Account
                            </button>
                        </h2>
                        <div id="deleteSection" class="accordion-collapse collapse <?= $deleteOpen ? 'show' : '' ?>"
                            data-bs-parent="#settingsAccordion">
                            <div class="accordion-body pt-2">
                                <p class="small">This permanently deletes your account, posts, comments, likes and pictures. It can't be undone.</p>
                                <form method="POST" action="<?= ROOT ?>account" class="d-flex flex-wrap gap-2 align-items-end"
                                    onsubmit="return confirm('Permanently delete your account and everything in it?')">
                                    <?= \Blog\Core\Csrf::field() ?>
                                    <input type="hidden" name="action" value="delete_account">
                                    <div class="flex-grow-1">
                                        <label class="form-label small fw-semibold" for="deletePass">Your password</label>
                                        <input type="password" name="current_pass" id="deletePass" class="form-control form-control-sm"
                                            autocomplete="current-password" required>
                                    </div>
                                    <button type="submit" class="btn btn-danger btn-sm">Delete My Account</button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/dashboard.js"></script>
    <script>
    function selectStyle(key, el) {
        document.querySelectorAll('.avatar-style-card').forEach(c => {
            c.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
            c.classList.add('border-light');
        });
        el.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
        el.classList.remove('border-light');
        document.getElementById('selectedStyle').value = key;
    }
    </script>
</body>

</html>