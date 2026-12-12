<?php
/**
 * @var array $article
 * @var \CodeIgniter\Validation\ValidationInterface|null $validation
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit News - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navigation Bar -->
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

    <!-- Edit News Form -->
    <div class="container mt-5 mb-5">

        <h2 class="fw-bold">Edit News Article</h2>

        <p class="text-secondary">
            Update the details of this news article.
        </p>

        <hr>

        <!-- Error Message -->
        <?php if (session()->getFlashdata('error')): ?>
            <p class="text-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <!-- Validation Errors -->
        <?php if (isset($validation)): ?>
            <div class="text-danger mb-3">
                <?= $validation->listErrors() ?>
            </div>
        <?php endif; ?>

        <!-- Edit Form -->
        <form action="<?= site_url('admin/news/update/' . $article['id']) ?>"
              method="post"
              enctype="multipart/form-data">

            <?= csrf_field() ?>

            <!-- News Title -->
            <div class="mb-3">

                <label class="form-label">News Title</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="<?= esc(old('title', $article['title'])) ?>"
                    required
                >

            </div>

            <!-- Description -->
            <div class="mb-3">

                <label class="form-label">Short Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3"
                    required><?= esc(old('description', $article['description'])) ?></textarea>

            </div>

            <!-- Full Content -->
            <div class="mb-3">

                <label class="form-label">Full Article Content</label>

                <textarea
                    name="content"
                    class="form-control"
                    rows="8"
                    required><?= esc(old('content', $article['content'])) ?></textarea>

            </div>

            <!-- Category -->
            <div class="mb-3">

                <label class="form-label">Category</label>

                <input
                    type="text"
                    name="category"
                    class="form-control"
                    value="<?= esc(old('category', $article['category'])) ?>"
                    required
                >

            </div>

            <!-- Existing Image -->
            <?php if (
                !empty($article['image'])
                && basename($article['image']) === $article['image']
                && is_file(FCPATH . 'uploads/news/' . $article['image'])
            ): ?>

                <div class="mb-3">

                    <label class="form-label">Current Image</label>

                    <div>
                        <img
                            src="<?= base_url('uploads/news/' . rawurlencode($article['image'])) ?>"
                            alt="Current news image"
                            style="max-width: 200px; height: auto;"
                        >
                    </div>

                </div>

            <?php endif; ?>

            <!-- Replace Image -->
            <div class="mb-3">

                <label class="form-label">Replace Image (Optional)</label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                >

            </div>

            <!-- Article Status -->
            <div class="mb-4">

                <label class="form-label">Article Status</label>

                <select name="status" class="form-select" required>

                    <option
                        value="draft"
                        <?= old('status', $article['status']) === 'draft' ? 'selected' : '' ?>
                    >
                        Draft
                    </option>

                    <option
                        value="published"
                        <?= old('status', $article['status']) === 'published' ? 'selected' : '' ?>
                    >
                        Published
                    </option>

                </select>

            </div>

            <!-- Update Button -->
            <button
                type="submit"
                class="btn border-0 bg-transparent text-dark px-0 fw-semibold"
            >
                Update News Article
            </button>

        </form>

        <!-- Back Link -->
        <div class="mt-4">

            <a href="<?= site_url('admin/news') ?>" class="text-dark text-decoration-none">
                ← Back to Manage News
            </a>

        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3">

        <p class="mb-0">NewsTech</p>

    </footer>

</body>
</html>
