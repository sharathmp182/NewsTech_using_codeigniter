
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-light py-3">
        <div class="container">

            <a href="<?= site_url('/') ?>" class="navbar-brand fw-bold text-dark">
                NewsTech
            </a>

            <div class="d-flex gap-3 align-items-center">

                <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none">
                    Home
                </a>

                <a href="<?= site_url('admin') ?>" class="text-dark text-decoration-none">
                    Admin Dashboard
                </a>

                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>

                    <button type="submit"
                        class="btn btn-link text-dark text-decoration-none p-0">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <!-- Admin Dashboard -->
    <div class="container mt-5 mb-5">

        <h2 class="fw-bold">
            Welcome, <?= esc(session()->get('user_name')) ?>!
        </h2>

        <p class="text-secondary">
            Welcome to the NewsTech Admin Dashboard.
        </p>

        <hr>

        <h5 class="fw-bold mb-3">
            Admin Panel
        </h5>

        <p>
            Manage your NewsTech articles from here.
        </p>

        <!-- News Management -->
        <div class="mt-4">

            <h5 class="fw-bold">
                News Management
            </h5>

            <p class="text-secondary">
                Add, edit, publish and delete news articles.
            </p>

            <div class="d-flex gap-4 mt-3">

                <a href="<?= site_url('admin/news') ?>"
                    class="text-dark fw-semibold">
                    Manage News
                </a>

                <a href="<?= site_url('admin/news/create') ?>"
                    class="text-dark fw-semibold">
                    Add New Article
                </a>

            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3">
        <p class="mb-0">NewsTech</p>
    </footer>

</body>
</html>
