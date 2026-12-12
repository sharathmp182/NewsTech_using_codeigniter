
<?php
/**
 * @var array $article
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($article['title']) ?> - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .article-image {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-light py-3">
        <div class="container">

            <a class="navbar-brand fw-bold text-dark" href="<?= site_url('/') ?>">
                NewsTech
            </a>

            <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none">
                Home
            </a>

        </div>
    </nav>

    <!-- Article Section -->
    <div class="container mt-5 mb-5">

        <div class="row justify-content-center">

            <div class="col-md-9">

                <!-- Back to Home -->
                <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none">
                    &larr; Back to Home
                </a>

                <div class="mt-4">

                    <!-- News Image -->
                    <?php if (
                        !empty($article['image'])
                        && basename($article['image']) === $article['image']
                        && is_file(FCPATH . 'uploads/news/' . $article['image'])
                    ): ?>

                        <div class="mb-4">

                            <img
                                src="<?= base_url('uploads/news/' . rawurlencode($article['image'])) ?>"
                                alt="<?= esc($article['title']) ?>"
                                class="article-image"
                            >

                        </div>

                    <?php endif; ?>

                    <!-- Category -->
                    <p class="text-secondary mb-2">
                        <?= esc($article['category']) ?>
                    </p>

                    <!-- Article Title -->
                    <h1 class="fw-bold mb-3">
                        <?= esc($article['title']) ?>
                    </h1>

                    <!-- Published Date -->
                    <p class="text-secondary">
                        Published:
                        <?= esc($article['created_at']) ?>
                    </p>

                    <hr>

                    <!-- Description -->
                    <h5 class="mb-4">
                        <?= esc($article['description']) ?>
                    </h5>

                    <!-- Full Article Content -->
                    <div class="fs-5">
                        <?= nl2br(esc($article['content'])) ?>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3">
        <p class="mb-0">NewsTech</p>
    </footer>

</body>

</html>
