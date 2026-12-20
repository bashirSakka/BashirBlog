<!-- COMPONENT: Upload Post Form -->
<section id="uploadForm" class="container-fluid p-0 py-5 fade-up">
    <div class="card p-4 shadow"
        style="border-radius: var(--radius-card); box-shadow: var(--shadow-card); background-color: var(--surface);">
        <h3 class="fw-bold mb-4" style="font-family: var(--font-head); color: var(--ink);">Create a New Post</h3>
        <?php if (!empty($postError)): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($postError) ?></div>
        <?php endif; ?>

        <form class="row g-3" enctype="multipart/form-data" method="post" action="">
            <?= \Blog\Core\Csrf::field() ?>
            <!-- Title -->
            <div class="col-12">
                <input type="text" name="title" class="form-control" placeholder="Post Title" maxlength="255"
                    style="border-radius: var(--radius-input); border: 1.5px solid var(--rule); padding: .75rem; font-family: var(--font-body); transition: var(--transition);">
            </div>

            <!-- Category -->
            <div class="col-md-6">
                <select class="form-select" name="category_id"
                    style="border-radius: var(--radius-input); border: 1.5px solid var(--rule); padding: .75rem; font-family: var(--font-body); transition: var(--transition);">
                    <option value="" selected disabled>Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->getId() ?>"><?= htmlspecialchars($category->getName()) ?></option>
                    <?php endforeach; ?>
                </select>

            </div>

            <!-- Author -->
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Author Name"
                    value="<?= htmlspecialchars($user->getName()) ?>"
                    style="border-radius: var(--radius-input); border: 1.5px solid var(--rule); padding: .75rem; font-family: var(--font-body); transition: var(--transition);">
            </div>

            <!-- Excerpt -->
            <div class="col-12">
                <textarea name="excerpt" class="form-control" rows="3" placeholder="Short Excerpt"
                    style="border-radius: var(--radius-input); border: 1.5px solid var(--rule); padding: .75rem; font-family: var(--font-body); transition: var(--transition);"></textarea>
            </div>

            <!-- Content -->
            <div class="col-12">
                <textarea name="body" class="form-control" rows="6" placeholder="Full Content (Markdown supported)" data-markdown
                    style="border-radius: var(--radius-input); border: 1.5px solid var(--rule); padding: .75rem; font-family: var(--font-body); transition: var(--transition);"></textarea>
            </div>
            <!-- Image Upload -->
            <div class="col-12">

                <label class="form-label fw-semibold mb-2" style="color: var(--ink); font-family: var(--font-body);">
                    Cover Image
                </label>

                <div id="dropZone" class="image-upload-box text-center p-4">

                    <input type="file" id="imageInput" name="img" accept="image/*" hidden>
                    <div class="container" id="container">
                        <img class="w-100" src="<?= ROOT ?>src/public/img/upload_logo.png">
                    </div>
                    <p class="mb-1" style="color: var(--muted);">
                        Click to upload or drag & drop
                    </p>
                    <small style="color: var(--muted);">JPG, PNG, GIF or WebP, up to 2 MB</small>
                </div>
            </div>
            <!-- Buttons -->
            <div class="col-12 d-flex justify-content-end gap-2">
                <button type="reset" class="btn btn-outline-secondary"
                    style="border-radius: var(--radius-card); padding: .5rem 1.5rem; transition: var(--transition);">Cancel</button>
                <button type="submit" name="post_blog" value="draft" class="btn btn-outline-primary"
                    style="border-radius: var(--radius-card); padding: .5rem 1.5rem;">Save draft</button>
                <button type="submit" name="post_blog" value="publish" class="btn btn-primary"
                    style="border-radius: var(--radius-card); padding: .5rem 1.5rem; box-shadow: var(--shadow-btn); transition: var(--transition);">Publish
                    Post</button>
            </div>
        </form>
    </div>
</section>