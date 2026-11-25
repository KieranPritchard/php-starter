<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account — BrandStore</title>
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
        NAVIGATION BAR
        ========================================================= -->
    <div class="auth-header">
        <?php include './includes/partials/navbar.php'; ?>
    </div>

    <!-- =========================================================
        REGISTER FORM
       ========================================================= -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="card-body p-0">
                            <div class="text-center mb-4">
                                <h1 class="h3 fw-bold mb-1">Create an account</h1>
                                <p class="text-muted mb-0">Join BrandStore for faster checkout &amp; order tracking</p>
                            </div>

                            <form action="register.php" method="post">
                                <!-- Full Name -->
                                <div class="mb-3">
                                    <label for="full_name" class="form-label fw-semibold">Full name</label>
                                    <input 
                                        type="text"
                                        class="form-control form-control-lg"
                                        id="full_name"
                                        name="full_name"
                                        placeholder="Alex Morgan"
                                        required
                                    >
                                </div>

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

                                <!-- Password -->
                                <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                    <input 
                                        type="password"
                                        class="form-control form-control-lg"
                                        id="password"
                                        name="password"
                                        placeholder="Create a password"
                                        required
                                    >
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-3">
                                    <label for="password_confirm" class="form-label fw-semibold">Confirm password</label>
                                    <input 
                                        type="password"
                                        class="form-control form-control-lg"
                                        id="password_confirm"
                                        name="password_confirm"
                                        placeholder="Re-enter your password"
                                        required
                                    >
                                </div>

                                <!-- Terms Agreement -->
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                    <label class="form-check-label text-muted small" for="terms">
                                        I agree to the <a href="terms.php" class="text-decoration-none">Terms</a> and <a href="privacy.php" class="text-decoration-none">Privacy Policy</a>
                                    </label>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-dark btn-lg w-100 fw-semibold">
                                    Create Account
                                </button>
                            </form>

                            <hr class="my-4">

                            <p class="text-center text-muted mb-0">
                                Already have an account?
                                <a href="login.php" class="fw-semibold text-decoration-none">Sign in</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

  <!-- =========================================================
       3. FOOTER
       ========================================================= -->
  <?php include './includes/partials/footer.php'; ?>

  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>