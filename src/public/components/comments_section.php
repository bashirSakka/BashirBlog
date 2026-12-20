<div id="comments" class="mt-5 pt-4 border-top">

    <h5 class="fw-bold mb-4">
        Comments
        <span class="badge bg-primary ms-2" style="font-size:.75rem;"><?= $commentCount ?></span>
    </h5>

    <?php if (empty($comments)): ?>
        <p class="text-muted mb-4" style="font-size:.9rem;">No comments yet — be the first!</p>
    <?php else: ?>
        <div <?= count($comments) >= 2 ? 'style="max-height:420px;overflow-y:auto;"' : '' ?> class="pe-1">
            <?php foreach ($comments as $c): ?>
                <div class="d-flex gap-3 mb-4 p-4  rounded-3 border">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:38px;height:38px;font-size:.82rem;">
                        <?= htmlspecialchars(mb_strtoupper(mb_substr($c->author, 0, 1))) ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <a href="Author?id=<?= (int) $c->getUser_id() ?>" class="fw-semibold text-reset text-decoration-none" style="font-size:.9rem;"><?= htmlspecialchars($c->author) ?></a>
                            <span class="text-muted"
                                style="font-size:.75rem;"><?= (new DateTime($c->getCreatedAt()))->format('M j, Y') ?></span>
                            <?php $isMine = $current_user_id && $c->getUser_id() == $current_user_id; ?>
                            <?php if ($isMine): ?>
                                <button type="button" class="btn btn-link p-0 ms-auto text-secondary text-decoration-none"
                                    data-bs-toggle="collapse" data-bs-target="#editComment<?= (int) $c->getId() ?>"
                                    aria-expanded="false" aria-controls="editComment<?= (int) $c->getId() ?>"
                                    aria-label="Edit comment"><i class="ti ti-pencil fs-4" aria-hidden="true"></i></button>
                            <?php endif; ?>
                            <?php if ($isMine || !empty($is_admin)): ?>
                                <form method="POST" action="SinglePost?action=deleteComment&post_id=<?= $post_id ?>"
                                    class="<?= $isMine ? '' : 'ms-auto ' ?>m-0">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="comment_id" value="<?= (int) $c->getId() ?>">
                                    <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none"
                                        style="font-size:12px;" aria-label="Delete comment"><i class="ti ti-trash fs-4"
                                            aria-hidden="true"></i></button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <p class="mb-0 text-secondary" style="font-size:.92rem;line-height:1.65;">
                            <?= nl2br(htmlspecialchars($c->body)) ?>
                        </p>
                        <?php if ($isMine): ?>
                            <form method="POST" action="SinglePost?action=editComment&post_id=<?= $post_id ?>"
                                class="collapse mt-3" id="editComment<?= (int) $c->getId() ?>">
                                <?= \Blog\Core\Csrf::field() ?>
                                <input type="hidden" name="comment_id" value="<?= (int) $c->getId() ?>">
                                <textarea name="body" class="form-control mb-2" rows="3" aria-label="Comment text"
                                    required><?= htmlspecialchars($c->body) ?></textarea>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <hr class="my-3 opacity-25">
            <?php endforeach; ?>
        </div>
        <?php
        [$pagePath, $filters, $pageParam, $pageAnchor] = ['SinglePost', ['post_id' => $post_id], 'cpage', '#comments'];
        include FILELOAD . 'components/pagination.php';
        ?>
    <?php endif; ?>

    <?php if ($current_user_id): ?>
    <!-- Comment form -->
    <form method="POST" action="SinglePost?action=comment&post_id=<?= $post_id ?>" class="mt-4 p-4  rounded-3 border">
        <?= \Blog\Core\Csrf::field() ?>
        <h6 class="fw-semibold mb-3">Leave a comment</h6>
        <div class="mb-3">
            <textarea name="body" class="form-control" rows="3" placeholder="Share your thoughts…" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Post Comment</button>
    </form>
    <?php else: ?>
        <p class="mt-4"><a href="<?= ROOT ?>login">Log in</a> or <a href="<?= ROOT ?>signUp">sign up</a> to leave a comment.</p>
    <?php endif; ?>

</div>