
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-light py-3">
        <div class="container">

            <a class="navbar-brand fw-bold text-dark" href="<?= site_url('/') ?>">
                NewsTech
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none">
                    Home
                </a>

                <a href="<?= site_url('dashboard') ?>" class="text-dark text-decoration-none">
                    Dashboard
                </a>

                <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>

                    <button type="submit"
                        class="btn btn-link text-dark text-decoration-none p-0">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </nav>

    <!-- Dashboard Section -->
    <div class="container mt-5 mb-5">

        <div class="row justify-content-center">

            <div class="col-md-9">

                <h2 class="fw-bold">
                    Welcome, <?= esc(session()->get('user_name')) ?>!
                </h2>

                <p class="text-secondary">
                    Welcome to your NewsTech user dashboard.
                </p>

                <hr>

                <!-- Account Information -->
                <h5 class="fw-bold mb-4">
                    Account Information
                </h5>

                <div class="mb-3">
                    <strong>Name:</strong>
                    <?= esc(session()->get('user_name')) ?>
                </div>

                <div class="mb-3">
                    <strong>Email:</strong>
                    <?= esc(session()->get('user_email')) ?>
                </div>

                <div class="mb-3">
                    <strong>Role:</strong>
                    <?= esc(session()->get('user_role')) ?>
                </div>

                <hr>

                <!-- Navigation -->
                <div class="mt-4">

                    <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none fw-semibold">
                        Explore Latest News →
                    </a>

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
