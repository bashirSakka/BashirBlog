<?php if ($user && $user->needsVerification()): ?>
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-2 py-2" role="status">
        <span class="me-auto">Open the link we sent to <strong><?= htmlspecialchars($user->getEmail()) ?></strong> to start posting and commenting.</span>
        <form method="POST" action="<?= ROOT ?>account" class="m-0">
            <?= \Blog\Core\Csrf::field() ?>
            <input type="hidden" name="action" value="resend_verification">
            <button type="submit" class="btn btn-sm btn-outline-dark">Send a new link</button>
        </form>
    </div>
<?php endif; ?>
