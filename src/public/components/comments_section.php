<div id="comments" class="mt-5 pt-4 border-top">

    <h5 class="fw-bold mb-4">
        Comments
        <span class="badge bg-primary ms-2" style="font-size:.75rem;"><?= count($comments) ?></span>
    </h5>

    <?php if (empty($comments)): ?>
        <p class="text-muted mb-4" style="font-size:.9rem;">No comments yet — be the first!</p>
    <?php else: ?>
        <div <?= count($comments) >= 2 ? 'style="max-height:420px;overflow-y:auto;"' : '' ?> class="pe-1">
            <?php foreach ($comments as $c): ?>
                <div class="d-flex gap-3 mb-4 p-4  rounded-3 border">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:38px;height:38px;font-size:.82rem;">
                        <?= strtoupper(substr($c->author, 0, 1)) ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-semibold" style="font-size:.9rem;"><?= htmlspecialchars($c->author) ?></span>
                            <span class="text-muted"
                                style="font-size:.75rem;"><?= (new DateTime($c->getCreatedAt()))->format('M j, Y') ?></span>
                            <?php if ($c->getUser_id() == $current_user_id || !empty($is_admin)): ?>
                                <form method="POST" action="SinglePost?action=deleteComment&post_id=<?= $post_id ?>"
                                    class="ms-auto m-0">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="comment_id" value="<?= (int) $c->getId() ?>">
                                    <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none"
                                        style="font-size:12px;" aria-label="Delete comment"><i class="ti ti-trash fs-4"
                                            aria-hidden="true"></i></button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <p class="mb-0 text-secondary" style="font-size:.92rem;line-height:1.65;">
                            <?= htmlspecialchars($c->body) ?>
                        </p>
                    </div>
                </div>
                <hr class="my-3 opacity-25">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Comment form -->
    <form method="POST" action="SinglePost?action=comment&post_id=<?= $post_id ?>" class="mt-4 p-4  rounded-3 border">
        <?= \Blog\Core\Csrf::field() ?>
        <h6 class="fw-semibold mb-3">Leave a comment</h6>
        <div class="mb-3">
            <textarea name="body" class="form-control" rows="3" placeholder="Share your thoughts…" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Post Comment</button>
    </form>

</div>