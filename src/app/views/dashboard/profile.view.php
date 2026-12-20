<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Profile — The.Blog</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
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
                    <a href="Author?id=<?= $user->getId() ?>" class="small">View public page</a>
                </div>
                <?php
                $messages = [
                    'post_updated' => 'Post updated successfully.',
                    'post_published' => 'Your post is now public.',
                    'draft_saved' => 'Draft saved. Only you can see it until you publish it.',
                ];
                if (is_string($message) && isset($messages[$message])): ?>
                    <div class="alert alert-success alert-dismissible fade show py-2 mb-3" role="alert">
                        <?= $messages[$message] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (!empty($postError)): ?>
                    <div class="alert alert-danger py-2 mb-3" role="alert"><?= htmlspecialchars($postError) ?></div>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white fw-bold">Basic Info</div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <img src="<?= \Blog\Core\AvatarHelper::src($user) ?>" width="90" height="90"
                                        class="rounded-circle border border-2 border-primary object-fit-cover"
                                        alt="avatar">
                                    <div class="fw-semibold mt-2"><?= htmlspecialchars($user->getName()) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($user->getProfession()) ?></small>
                                </div>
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
                        <h6 class="fw-bold mb-0">My Posts <span
                                class="badge bg-primary ms-1"><?= $pager->totalItems ?></span>
                        </h6>
                    </div>
                    <?php if (empty($myPosts)): ?>
                        <p class="text-muted small">You haven't written any posts yet.</p>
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
                                            <th style="font-size:.75rem;" class="text-center"><i class="ti ti-message"></i>
                                            </th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($myPosts as $p): ?>
                                            <tr>
                                                <td>
                                                    <a href="SinglePost?action=read&post_id=<?= $p->getId() ?>"
                                                        class="text-decoration-none fw-medium text-dark"
                                                        style="font-size:.88rem;">
                                                        <?= htmlspecialchars($p->getTitle()) ?>
                                                    </a>
                                                    <?php if ($p->is_draft): ?>
                                                        <span class="badge bg-warning text-dark ms-1">Draft</span>
                                                    <?php endif; ?>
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
                                                <td class="text-center text-muted" style="font-size:.85rem;">
                                                    <?= $p->like_count ?>
                                                </td>
                                                <td class="text-center text-muted" style="font-size:.85rem;">
                                                    <?= $p->comment_count ?></td>
                                                <td class="d-flex gap-1">
                                                    <button class="btn btn-sm btn-outline-secondary py-0 px-2"
                                                        data-bs-toggle="modal" data-bs-target="#editPostModal"
                                                        data-id="<?= $p->getId() ?>"
                                                        data-title="<?= htmlspecialchars($p->getTitle(), ENT_QUOTES) ?>"
                                                        data-excerpt="<?= htmlspecialchars($p->getExcerpt(), ENT_QUOTES) ?>"
                                                        data-body="<?= htmlspecialchars($p->getContent(), ENT_QUOTES) ?>"
                                                        data-image="<?= ROOT ?>src/public/Posts/<?= htmlspecialchars($p->getImgName() ?? 'default.png') ?>"
                                                        data-draft="<?= (int) $p->is_draft ?>"
                                                        data-category="<?= $p->getCategory_id() ?>" style="font-size:.75rem;">
                                                        <i class="ti ti-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="news?action=delete&post_id=<?= $p->getId() ?>"
                                                        class="m-0" onsubmit="return confirm('Delete this post?')">
                                                        <?= \Blog\Core\Csrf::field() ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                            style="font-size:.75rem;">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php
                        $pagePath = 'profile';
                        include FILELOAD . 'components/pagination.php';
                        ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
    <!-- Edit Post Modal -->
    <div class="modal fade" id="editPostModal" tabindex="-1" aria-labelledby="editPostModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="editPostModalLabel">Edit Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="<?= ROOT ?>profile" enctype="multipart/form-data">
                    <?= \Blog\Core\Csrf::field() ?>
                    <input type="hidden" name="action" value="update_post">
                    <input type="hidden" name="post_id" id="editPostId">
                    <div class="modal-body row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control form-control-sm" maxlength="255"
                                required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Excerpt</label>
                            <textarea name="excerpt" id="editExcerpt" class="form-control form-control-sm"
                                rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Category</label>
                            <select name="category_id" id="editCategory" class="form-select form-select-sm" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->getId() ?>"><?= htmlspecialchars($cat->getName()) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Body</label>
                            <textarea name="body" id="editBody" class="form-control form-control-sm" rows="8"
                                data-markdown required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold" for="editImage">Cover image</label>
                            <div class="d-flex align-items-center gap-3">
                                <img id="editImagePreview" src="" alt="Current cover" width="120" height="68"
                                    class="rounded object-fit-cover">
                                <div class="flex-grow-1">
                                    <input type="file" name="img" id="editImage" class="form-control form-control-sm"
                                        accept="image/jpeg,image/png,image/gif,image/webp">
                                    <small class="text-muted">Leave empty to keep the current image. Up to 2 MB.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="editSave">Save Changes</button>
                        <button type="submit" name="visibility" value="publish" class="btn btn-success btn-sm"
                            id="editPublish" hidden>Publish</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/editor.js"></script>
    <script>
    document.getElementById('editImage').addEventListener('change', function() {
        if (this.files[0]) document.getElementById('editImagePreview').src = URL.createObjectURL(this.files[0]);
    });
    document.getElementById('editPostModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('editPostId').value = btn.dataset.id;
        document.getElementById('editTitle').value = btn.dataset.title;
        document.getElementById('editExcerpt').value = btn.dataset.excerpt;
        document.getElementById('editBody').value = btn.dataset.body;
        document.getElementById('editCategory').value = btn.dataset.category;
        const draft = btn.dataset.draft === '1';
        document.getElementById('editPublish').hidden = !draft;
        document.getElementById('editSave').textContent = draft ? 'Save draft' : 'Save Changes';
        document.getElementById('editImage').value = '';
        document.getElementById('editImagePreview').src = btn.dataset.image;
    });
    </script>
</body>

</html>