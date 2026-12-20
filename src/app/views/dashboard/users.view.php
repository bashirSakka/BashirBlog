<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Users — The.Blog</title>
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
                <div class="d-flex align-items-center border-bottom pb-2 mb-4">
                    <h5 class="fw-bold mb-0">Users <span class="badge bg-primary ms-1"><?= $pager->totalItems ?></span></h5>
                </div>

                <?php
                $messages = [
                    'promoted' => 'That person is now an admin.',
                    'demoted' => 'That person is no longer an admin.',
                    'banned' => 'That person is banned and has been signed out.',
                    'unbanned' => 'That person can sign in again.',
                    'deleted' => 'The account and everything in it has been deleted.',
                ];
                $errors = [
                    'self' => 'You can\'t change your own account here. Use Settings instead.',
                    'failed' => 'Nothing was changed. The account may have changed since you opened this page.',
                ];
                $message = is_string($message) ? $message : '';
                $text = $messages[$message] ?? $errors[$message] ?? null;
                ?>
                <?php if ($text): ?>
                    <div class="alert alert-<?= isset($errors[$message]) ? 'danger' : 'success' ?> py-2" role="alert"><?= $text ?></div>
                <?php endif; ?>

                <form method="GET" action="<?= ROOT ?>users" class="d-flex gap-2 mb-3" style="max-width:420px;">
                    <input type="search" name="q" class="form-control form-control-sm" placeholder="Search names and emails"
                        aria-label="Search names and emails" value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                </form>

                <?php if (!$users): ?>
                    <p class="text-body-secondary">Nobody matches that search.</p>
                <?php else: ?>
                    <?php
                    $badges = ['admin' => 'bg-warning text-dark', 'banned' => 'bg-danger'];
                    $delete = ['Delete', 'outline-danger', 'Permanently delete %s and all their posts and comments?'];
                    $buttons = [
                        'user' => [
                            'promote' => ['Make admin', 'outline-primary', 'Give %s full admin rights?'],
                            'ban' => ['Ban', 'outline-secondary', 'Ban %s and sign them out?'],
                            'delete' => $delete,
                        ],
                        'admin' => ['demote' => ['Remove admin', 'outline-secondary', 'Take admin rights away from %s?']],
                        'banned' => ['unban' => ['Unban', 'outline-primary', 'Let %s sign in again?'], 'delete' => $delete],
                    ];
                    ?>
                    <div class="card border-0 shadow-sm">
                        <div class="table-responsive position-relative">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr class="small">
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th class="text-end">Posts</th>
                                        <th><span class="visually-hidden">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                        <?php $status = $u->getStatus() ?: 'user'; ?>
                                        <tr>
                                            <td>
                                                <a href="Author?id=<?= $u->getId() ?>" class="text-reset text-decoration-none d-flex align-items-center gap-2">
                                                    <img src="<?= \Blog\Core\AvatarHelper::src($u) ?>" width="28" height="28"
                                                        class="rounded-circle object-fit-cover" alt="">
                                                    <?= htmlspecialchars($u->getName()) ?>
                                                </a>
                                            </td>
                                            <td class="small">
                                                <?= htmlspecialchars($u->getEmail()) ?>
                                                <?php if ($u->needsVerification()): ?>
                                                    <span class="badge bg-secondary">Not confirmed</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge <?= $badges[$status] ?? 'bg-secondary' ?>"><?= htmlspecialchars(ucfirst($status)) ?></span></td>
                                            <td class="text-end"><?= (int) $u->post_count ?></td>
                                            <td>
                                                <?php if ((int) $u->getId() === (int) $user->getId()): ?>
                                                    <span class="small text-body-secondary d-block text-end">You</span>
                                                <?php else: ?>
                                                    <div class="d-flex gap-1 justify-content-end">
                                                        <?php foreach ($buttons[$status] ?? [] as $action => [$label, $style, $question]): ?>
                                                            <form method="POST" action="<?= ROOT ?>users" class="m-0"
                                                                data-confirm="<?= htmlspecialchars(sprintf($question, $u->getName())) ?>"
                                                                onsubmit="return confirm(this.dataset.confirm)">
                                                                <?= \Blog\Core\Csrf::field() ?>
                                                                <input type="hidden" name="action" value="<?= $action ?>">
                                                                <input type="hidden" name="user_id" value="<?= $u->getId() ?>">
                                                                <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">
                                                                <input type="hidden" name="page" value="<?= $pager->page ?>">
                                                                <button type="submit" class="btn btn-sm btn-<?= $style ?> text-nowrap"><?= $label ?></button>
                                                            </form>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php
                    [$pagePath, $filters] = ['users', array_filter(['q' => $search])];
                    include FILELOAD . 'components/pagination.php';
                    ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
