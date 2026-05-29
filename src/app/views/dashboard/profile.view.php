<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Profile — The.Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/dashboard.css">

</head>

<body>
    <div class="container-fluid p-0">
    <div class="row g-0">

        <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

        <div class="main-content col p-4">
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
                                    <small class="text-uppercase text-muted fw-semibold d-block"
                                        style="font-size:.65rem;letter-spacing:.6px;">Full Name</small>
                                    <span class="small"><?= htmlspecialchars($user->getName()) ?></span>
                                </li>
                                <li class="mb-3">
                                    <small class="text-uppercase text-muted fw-semibold d-block"
                                        style="font-size:.65rem;letter-spacing:.6px;">Email</small>
                                    <span class="small"><?= htmlspecialchars($user->getEmail()) ?></span>
                                </li>
                                <li class="mb-3">
                                    <small class="text-uppercase text-muted fw-semibold d-block"
                                        style="font-size:.65rem;letter-spacing:.6px;">Profession</small>
                                    <span
                                        class="badge bg-success"><?= htmlspecialchars($user->getProfession()) ?></span>
                                </li>
                                <li>
                                    <small class="text-uppercase text-muted fw-semibold d-block"
                                        style="font-size:.65rem;letter-spacing:.6px;">Bio</small>
                                    <span class="small text-muted"><?= htmlspecialchars($user->getBio()) ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            <!-- My Posts -->
            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="fw-bold mb-0">My Posts <span class="badge bg-primary ms-1"><?= count($myPosts) ?></span>
                    </h6>
                </div>
                <?php if (empty($myPosts)): ?>
                    <p class="text-muted small">You haven't published any posts yet.</p>
                <?php else: ?>
                    <div class="card border-0 shadow-sm">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="font-size:.75rem;">Title</th>
                                        <th style="font-size:.75rem;">Category</th>
                                        <th style="font-size:.75rem;">Date</th>
                                        <th style="font-size:.75rem;" class="text-center"><i class="ti ti-thumb-up"></i>
                                        </th>
                                        <th style="font-size:.75rem;" class="text-center"><i class="ti ti-message"></i></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myPosts as $p): ?>
                                        <tr>
                                            <td>
                                                <a href="SinglePost?action=read&post_id=<?= $p->getId() ?>"
                                                    class="text-decoration-none fw-medium text-dark" style="font-size:.88rem;">
                                                    <?= htmlspecialchars($p->getTitle()) ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary"
                                                    style="font-size:.72rem;">
                                                    <?= htmlspecialchars($p->category_name ?? '—') ?>
                                                </span>
                                            </td>
                                            <td class="text-muted" style="font-size:.8rem;">
                                                <?= (new DateTime($p->getCreatedAt()))->format('M j, Y') ?>
                                            </td>
                                            <td class="text-center text-muted" style="font-size:.85rem;"><?= $p->like_count ?>
                                            </td>
                                            <td class="text-center text-muted" style="font-size:.85rem;">
                                                <?= $p->comment_count ?></td>
                                            <td>
                                                <a href="news?action=delete&post_id=<?= $p->getId() ?>"
                                                    class="btn btn-sm btn-outline-danger py-0 px-2"
                                                    onclick="return confirm('Delete this post?')" style="font-size:.75rem;">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>