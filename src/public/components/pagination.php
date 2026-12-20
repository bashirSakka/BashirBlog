<?php if ($pager->totalPages > 1):
    // The including page may set $pagePath, $filters, $pageParam and $pageAnchor.
    $pageUrl = fn(int $n) => ($pagePath ?? 'news') . '?' . htmlspecialchars(http_build_query([$pageParam ?? 'page' => $n] + ($filters ?? []))) . ($pageAnchor ?? ''); ?>
    <nav aria-label="Pages" class="mt-2">
        <ul class="pagination justify-content-center flex-wrap">
            <?php if ($pager->page > 1): ?>
                <li class="page-item"><a class="page-link" rel="prev" href="<?= $pageUrl($pager->page - 1) ?>">Previous</a></li>
            <?php endif; ?>
            <?php foreach ($pager->links() as $n): ?>
                <?php if ($n === null): ?>
                    <li class="page-item disabled"><span class="page-link">…</span></li>
                <?php elseif ($n === $pager->page): ?>
                    <li class="page-item active" aria-current="page"><span class="page-link"><?= $n ?></span></li>
                <?php else: ?>
                    <li class="page-item"><a class="page-link" href="<?= $pageUrl($n) ?>"><?= $n ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if ($pager->page < $pager->totalPages): ?>
                <li class="page-item"><a class="page-link" rel="next" href="<?= $pageUrl($pager->page + 1) ?>">Next</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>
