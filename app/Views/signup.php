
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up - NewsTech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <!-- Registration Form -->
    <div class="container mt-5 mb-5">

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card shadow-sm">

                    <div class="card-body p-4">

                        <h2 class="text-center fw-bold mb-2">
                            Create Account
                        </h2>

                        <p class="text-center text-secondary mb-4">
                            Join NewsTech today
                        </p>

                        <?php if (session()->getFlashdata('error')): ?>
                            <p class="text-center text-danger">
                                <?= esc(session()->getFlashdata('error')) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Validation Errors -->
                        <?php if (isset($validation)): ?>
                            <div class="text-dark mb-3">
                                <?= $validation->listErrors() ?>
                            </div>
                        <?php endif; ?>

                        <!-- Registration Form -->
                        <form action="<?= site_url('register') ?>" method="post">

                            <?= csrf_field() ?>

                            <!-- Full Name -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    value="<?= esc(old('name') ?? '') ?>"
                                    required
                                >

                            </div>

                            <!-- Email -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="<?= esc(old('email') ?? '') ?>"
                                    required
                                >

                            </div>

                            <!-- Password -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    required
                                >

                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Confirm Password
                                </label>

                                <input
                                    type="password"
                                    name="confirm_password"
                                    class="form-control"
                                    placeholder="Confirm your password"
                                    required
                                >

                            </div>

                            <!-- Create Account -->
                            <button
                                type="submit"
                                class="w-100 border-0 bg-transparent text-dark py-2">
                                Create Account
                            </button>

                        </form>

                        <!-- Login Link -->
                        <p class="text-center mt-4 mb-0">
                            Already have an account?

                            <a href="<?= site_url('login') ?>"
                               class="text-primary fw-semibold">
                                Login
                            </a>
                        </p>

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
