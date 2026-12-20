<?php
use Blog\Models\StatsModel;
$share = fn(int $part, int $whole): int => $whole > 0 ? (int) round($part / $whole * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Dashboard — The.Blog</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href=" <?= ROOT ?>src/public/assets/css/dashboard.css">
    <link rel="stylesheet" href=" <?= ROOT ?>src/public/assets/css/cards.css">

    <link rel="stylesheet" href=" <?= ROOT ?>src/public/assets/css/post_cards.css">


</head>

<body>

    <div class="container-fluid p-0">
        <div class="row g-0">

            <!-- ── Sidebar ── -->
            <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

            <!-- ── Main ── -->
            <div class="main-content col p-4">

                <!-- Topbar -->
                <div class="d-flex align-items-center justify-content-between my-5 mb-4 pb-3 border-bottom">
                    <h4 class="fw-bold mb-0" id="pageTitle">Overview</h4>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small"><?= date('l, F j Y') ?></span>
                        <img src="<?= \Blog\Core\AvatarHelper::src($user) ?>" width="38" height="38"
                            class="rounded-circle border border-2 border-primary object-fit-cover" alt="avatar">
                    </div>
                </div>

                <!-- ── Overview ── -->
                <div class="section show" id="overview">

                    <div class="row g-3 mb-4 overflow-hidden">
                        <div class="col-lg-4 cardIn">
                            <div class="card    stat-card border-0 shadow-sm h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                                            style="letter-spacing:.8px;font-size:.7rem;">Total Posts</p>
                                        <h3 class="fw-bold mb-0"><?= $totals['posts'] ?></h3>
                                        <small class="text-success"><?= $totals['recent_posts'] ?> in the last 7 days</small>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                        <i class="ti ti-photo fs-4 text-primary"></i>
                                    </div>
                                </div>
                                <div class="card-footer border-0 bg-transparent pt-0 pb-2 px-3">
                                    <div class="progress" style="height:3px;">
                                        <div class="progress-bar bg-primary" style="width:<?= $share($totals['recent_posts'], $totals['posts']) ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 cardIn">
                            <div class="card stat-card   border-0 shadow-sm h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                                            style="letter-spacing:.8px;font-size:.7rem;">Categories</p>
                                        <h3 class="fw-bold mb-0"><?= $totals['categories'] ?></h3>
                                        <small class="text-info"><?= $totals['used_categories'] ?> with posts</small>
                                    </div>
                                    <div class="bg-info bg-opacity-10 rounded-3 p-3">
                                        <i class="ti ti-list fs-4 text-info"></i>
                                    </div>
                                </div>
                                <div class="card-footer border-0 bg-transparent pt-0 pb-2 px-3">
                                    <div class="progress" style="height:3px;">
                                        <div class="progress-bar bg-info" style="width:<?= $share($totals['used_categories'], $totals['categories']) ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 cardIn">
                            <div class="card stat-card   border-0 shadow-sm h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small text-uppercase fw-semibold mb-1"
                                            style="letter-spacing:.8px;font-size:.7rem;">Users</p>
                                        <h3 class="fw-bold mb-0"><?= $totals['users'] ?></h3>
                                        <small class="text-warning"><?= $totals['posting_users'] ?> have posted</small>
                                    </div>
                                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                        <i class="ti ti-users fs-4 text-warning"></i>
                                    </div>
                                </div>
                                <div class="card-footer border-0 bg-transparent pt-0 pb-2 px-3">
                                    <div class="progress" style="height:3px;">
                                        <div class="progress-bar bg-warning" style="width:<?= $share($totals['posting_users'], $totals['users']) ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 ">
                        <div class="col-lg-8 fade-up">
                            <div class="card border-0 shadow-sm h-100">
                                <div
                                    class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-0">Activity</h6>
                                    <span class="text-muted small">Last 7 days</span>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="myChart" role="img"
                                            aria-label="Posts, comments and likes per day over the last 7 days. The same figures are in the table below."></canvas>
                                    </div>
                                    <script type="application/json" id="activityData"><?= json_encode($activity, JSON_HEX_TAG) ?></script>
                                    <details class="mt-3 small">
                                        <summary class="text-muted">Show as table</summary>
                                        <table class="table table-sm mt-2 mb-0">
                                            <thead>
                                                <tr><th>Day</th><th>Posts</th><th>Comments</th><th>Likes</th></tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($activity as $day): ?>
                                                    <tr>
                                                        <td><?= $day['label'] ?></td>
                                                        <td><?= $day['posts'] ?></td>
                                                        <td><?= $day['comments'] ?></td>
                                                        <td><?= $day['likes'] ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </details>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 fade-up">
                            <div class="card border-0 shadow-sm h-100">
                                <div
                                    class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-0">Latest Posts</h6>
                                    <i class="ti ti-news text-primary"></i>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($latestPosts as $latest): ?>
                                        <li class="list-group-item post-row">
                                            <a href="SinglePost?action=read&post_id=<?= $latest->id ?>"
                                                class="d-flex justify-content-between align-items-center gap-2 text-body text-decoration-none">
                                                <span class="small fw-medium text-truncate"><?= htmlspecialchars($latest->title ?? 'Untitled') ?></span>
                                                <small class="text-muted text-nowrap"><?= StatsModel::ago((int) $latest->age) ?></small>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <?php if (!$latestPosts): ?>
                                        <li class="list-group-item small text-muted">No posts yet.</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php include_once FILELOAD . 'components/upload_form.php'; ?>
                </div>


            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/dashboard.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/chart.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/editor.js"></script>
    <script src="<?= ROOT ?>src/public/assets/js/observer.js"></script>

</body>

</html>