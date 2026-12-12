
<?php
/**
 * @var array $news
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage News - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-light py-3">
        <div class="container">

            <a href="<?= site_url('/') ?>" class="navbar-brand fw-bold text-dark">
                NewsTech
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="<?= site_url('admin') ?>" class="text-dark text-decoration-none">
                    Admin Dashboard
                </a>

                <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none">
                    Home
                </a>

                <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                    <?= csrf_field() ?>

                    <button type="submit"
                        class="btn btn-link text-dark text-decoration-none p-0">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <!-- News Management -->
    <div class="container mt-5 mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold">Manage News</h2>

                <p class="text-secondary mb-0">
                    View, add, edit and delete news articles.
                </p>
            </div>

            <a href="<?= site_url('admin/news/create') ?>"
                class="text-dark text-decoration-none fw-semibold">
                + Add News
            </a>

        </div>

        <hr>

        <!-- Success Message -->
        <?php if (session()->getFlashdata('success')): ?>

            <div class="alert alert-light border text-dark">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>

        <?php endif; ?>

        <!-- Error Message -->
        <?php if (session()->getFlashdata('error')): ?>

            <div class="alert alert-light border text-dark">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>

        <?php endif; ?>

        <!-- News Table -->
        <?php if (!empty($news)): ?>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle w-100">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Published Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($news as $article): ?>

                            <tr>

                                <td>
                                    <?= esc($article['id']) ?>
                                </td>

                                <td>
                                    <?= esc($article['title']) ?>
                                </td>

                                <td>
                                    <?= esc($article['category']) ?>
                                </td>

                                <td>
                                    <?= esc(ucfirst($article['status'])) ?>
                                </td>

                                <td>
                                    <?= esc($article['created_at']) ?>
                                </td>

                                <!-- Actions -->
                                <td>

                                    <div class="d-flex align-items-center justify-content-center gap-3">

                                        <!-- Edit -->
                                        <a href="<?= site_url('admin/news/edit/' . $article['id']) ?>"
                                            class="text-dark text-decoration-none">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form
                                            action="<?= site_url('admin/news/delete/' . $article['id']) ?>"
                                            method="post"
                                            class="m-0"
                                            onsubmit="return confirm('Are you sure you want to delete this article?');">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                class="btn btn-link text-dark text-decoration-none p-0">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="text-secondary">
                No news articles found.
            </p>

        <?php endif; ?>

        <!-- Back Link -->
        <div class="mt-4">

            <a href="<?= site_url('admin') ?>" class="text-dark text-decoration-none">
                ← Back to Admin Dashboard
            </a>

        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3">
        <p class="mb-0">NewsTech</p>
    </footer>

</body>
</html>
