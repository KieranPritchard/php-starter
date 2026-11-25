<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — BrandStore</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .auth-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- =========================================================
         TOP NAVIGATION BAR
         ========================================================= -->
    <div class="auth-header">
        <?php include 'navbar.php'; ?>
    </div>

    <!-- =========================================================
         CENTERED RESET PASSWORD CARD
         ========================================================= -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="card-body p-0">
                            <div class="text-center mb-4">
                                <h1 class="h3 fw-bold mb-1">Reset password</h1>
                                <p class="text-muted mb-0">
                                    Enter your account email and choose a new password.
                                </p>
                            </div>

                            <form action="forgot-password.php" method="post">
                                <!-- Email Address -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email address</label>
                                    <input
                                        type="email"
                                        class="form-control form-control-lg"
                                        id="email"
                                        name="email"
                                        placeholder="you@example.com"
                                        required
                                    >
                                </div>

                                <!-- New Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">New password</label>
                                    <input
                                        type="password"
                                        class="form-control form-control-lg"
                                        id="password"
                                        name="password"
                                        placeholder="Enter a new password"
                                        required
                                    >
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-4">
                                    <label for="password_confirm" class="form-label fw-semibold">Confirm password</label>
                                    <input
                                        type="password"
                                        class="form-control form-control-lg"
                                        id="password_confirm"
                                        name="password_confirm"
                                        placeholder="Re-enter your new password"
                                        required
                                    >
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-dark btn-lg w-100 fw-semibold">
                                    Reset Password
                                </button>
                            </form>

                            <hr class="my-4">

                            <p class="text-center text-muted mb-0">
                                Remembered your password?
                                <a href="login.php" class="fw-semibold text-decoration-none">Back to sign in</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- =========================================================
         FOOTER
         ========================================================= -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>