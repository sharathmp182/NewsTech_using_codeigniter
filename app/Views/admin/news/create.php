
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add News - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-light py-3">
        <div class="container">
            <a href="<?= site_url('/') ?>" class="navbar-brand fw-bold text-dark">
                NewsTech
            </a>
            <div class="d-flex gap-3">
                <a href="<?= site_url('admin') ?>" class="text-dark text-decoration-none">
                    Admin Dashboard
                </a>
                <a href="<?= site_url('admin/news') ?>" class="text-dark text-decoration-none">
                    Manage News
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <h2 class="fw-bold">Add News Article</h2>
        <p class="text-secondary">
            Enter the details below to create a news article.
        </p>
        <hr>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="text-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($validation)): ?>
            <div class="text-danger mb-3">
                <?= $validation->listErrors() ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/news/store') ?>"
              method="post"
              enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">News Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="<?= esc(old('title') ?? '') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Short Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="3"
                          required><?= esc(old('description') ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Full Article Content</label>
                <textarea name="content"
                          class="form-control"
                          rows="8"
                          required><?= esc(old('content') ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text"
                       name="category"
                       class="form-control"
                       value="<?= esc(old('category') ?? '') ?>"
                       placeholder="Example: Technology"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">News Image</label>
                <input type="file"
                       name="image"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="mb-4">
                <label class="form-label">Article Status</label>
                <select name="status" class="form-select" required>
                    <option value="draft" <?= old('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= old('status') === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>

            <button type="submit"
                    class="btn border-0 bg-transparent text-dark px-0 fw-semibold">
                Save News Article
            </button>
        </form>

        <div class="mt-4">
            <a href="<?= site_url('admin/news') ?>" class="text-dark text-decoration-none">
                ← Back to Manage News
            </a>
        </div>
    </div>

    <footer class="bg-light text-center py-3">
        <p class="mb-0">NewsTech</p>
    </footer>

</body>
</html>
