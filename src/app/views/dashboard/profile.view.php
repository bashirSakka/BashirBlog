<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Profile — The.Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/dashboard.css">

</head>
<body>
    <div class="d-flex">

        <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

        <div class="main-content flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h5 class="fw-bold mb-0">My Profile</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">Basic Info</div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3">
                                    <small class="text-uppercase text-muted fw-semibold d-block" style="font-size:.65rem;letter-spacing:.6px;">Full Name</small>
                                    <span class="small"><?= htmlspecialchars($user->getName()) ?></span>
                                </li>
                                <li class="mb-3">
                                    <small class="text-uppercase text-muted fw-semibold d-block" style="font-size:.65rem;letter-spacing:.6px;">Email</small>
                                    <span class="small"><?= htmlspecialchars($user->getEmail()) ?></span>
                                </li>
                                <li class="mb-3">
                                    <small class="text-uppercase text-muted fw-semibold d-block" style="font-size:.65rem;letter-spacing:.6px;">Profession</small>
                                    <span class="badge bg-success"><?= htmlspecialchars($user->getSkills()) ?></span>
                                </li>
                                <li>
                                    <small class="text-uppercase text-muted fw-semibold d-block" style="font-size:.65rem;letter-spacing:.6px;">Bio</small>
                                    <span class="small text-muted"><?= htmlspecialchars($user->getBio()) ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">Skills</div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <?php foreach ($skills as $skill): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1" style="font-size:.78rem;">
                                            <?= htmlspecialchars($skill) ?>
                                        </span>
                                <?php endforeach; ?>
                            </div>
                            <p class="text-muted small mb-0">Total: <strong class="text-dark"><?= count($skills) ?></strong> skills</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="<?= ROOT ?>node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
