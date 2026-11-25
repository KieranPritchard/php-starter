<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In — BrandStore</title>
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
        <?php include './includes/partials/navbar.php'; ?>
    </div>

    <!-- =========================================================
       CENTERED LOGIN CARD
       ========================================================= -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="card-body p-0">
                            <div class="text-center mb-4">
                                <h1 class="h3 fw-bold mb-1">Welcome back</h1>
                                <p class="text-muted mb-0">Sign in to your BrandStore account</p>
                            </div>

                            <form action="login.php" method="post">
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
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="password" class="form-label fw-semibold mb-0">Password</label>
                                        <a href="forgot-password.php" class="small text-decoration-none">Forgot password?</a>
                                    </div>
                                    <input 
                                        type="password"
                                        class="form-control form-control-lg"
                                        id="password"
                                        name="password"
                                        placeholder="Enter your password"
                                        required
                                    >
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-dark btn-lg w-100 fw-semibold">
                                    Sign In
                                </button>
                            </form>

                            <hr class="my-4">

                            <p class="text-center text-muted mb-0">
                                Don’t have an account?
                                <a href="register.php" class="fw-semibold text-decoration-none">Create one</a>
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
    <?php include './includes/partials/footer.php'; ?>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>