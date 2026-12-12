
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .news-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-light py-3">
        <div class="container">

            <a class="navbar-brand fw-bold text-dark" href="<?= site_url('/') ?>">
                NewsTech
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none">Home</a>

                <?php if (session()->get('isLoggedIn')): ?>

                    <?php if (session()->get('user_role') === 'admin'): ?>

                        <a href="<?= site_url('admin') ?>" class="text-dark text-decoration-none">
                            Admin Dashboard
                        </a>

                    <?php else: ?>

                        <a href="<?= site_url('dashboard') ?>" class="text-dark text-decoration-none">
                            Dashboard
                        </a>

                    <?php endif; ?>

                    <span>
                        Welcome, <?= esc(session()->get('user_name')) ?>
                    </span>

                    <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>

                        <button type="submit"
                            class="btn btn-link text-dark text-decoration-none p-0">
                            Logout
                        </button>
                    </form>

                <?php else: ?>

                    <a href="<?= site_url('login') ?>" class="text-dark text-decoration-none">
                        Login
                    </a>

                    <a href="<?= site_url('signup') ?>" class="text-dark text-decoration-none">
                        Sign Up
                    </a>

                <?php endif; ?>

            </div>
        </div>
    </nav>

    <!-- Success Message -->
    <div class="container mt-3">

        <?php if (session()->getFlashdata('success')): ?>

            <p class="text-center">
                <?= esc(session()->getFlashdata('success')) ?>
            </p>

        <?php endif; ?>

    </div>

    <!-- Latest News -->
    <div class="container mt-5 mb-5">

        <h1 class="text-center fw-bold">
            Latest News
        </h1>

        <p class="text-center text-secondary">
            Read the latest technology news and updates.
        </p>

        <form action="<?= site_url('/') ?>" method="get" class="row g-2 justify-content-center mt-4">
            <div class="col-12 col-md-5">
                <label for="news-search" class="visually-hidden">Search news</label>
                <input
                    id="news-search"
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Search news"
                    value="<?= esc($search ?? '') ?>"
                >
            </div>
            <div class="col-12 col-md-3">
                <label for="news-category" class="visually-hidden">Category</label>
                <select id="news-category" name="category" class="form-select">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= esc($category) ?>"
                            <?= ($selectedCategory ?? '') === $category ? 'selected' : '' ?>
                        >
                            <?= esc($category) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-auto">
                <button type="submit" class="btn btn-dark w-100">Search</button>
            </div>
        </form>

        <div class="row mt-4">

            <?php if (!empty($news)): ?>

                <?php foreach ($news as $article): ?>

                    <div class="col-md-6 mb-4">

                        <div class="card h-100 shadow-sm">

                            <!-- News Image -->
                            <?php if (
                                !empty($article['image'])
                                && basename($article['image']) === $article['image']
                                && is_file(FCPATH . 'uploads/news/' . $article['image'])
                            ): ?>

                                <img
                                    src="<?= base_url('uploads/news/' . rawurlencode($article['image'])) ?>"
                                    class="news-image"
                                    alt="<?= esc($article['title']) ?>"
                                >

                            <?php endif; ?>

                            <!-- News Details -->
                            <div class="card-body">

                                <p class="text-secondary mb-2">
                                    <?= esc($article['category'] ?? '') ?>
                                </p>

                                <h5 class="card-title">
                                    <?= esc($article['title'] ?? '') ?>
                                </h5>

                                <p class="card-text">
                                    <?= esc($article['description'] ?? '') ?>
                                </p>

                                <small class="text-secondary">
                                    Published:
                                    <?= esc($article['created_at'] ?? '') ?>
                                </small>

                                <div class="mt-3">

                                    <a
                                        href="<?= site_url('article/' . $article['id']) ?>"
                                        class="text-dark fw-semibold text-decoration-none"
                                    >
                                        Read More →
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">

                    <p class="text-secondary">
                        No news articles available currently.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3">

        <p class="mb-0">NewsTech</p>

    </footer>

</body>
</html>
