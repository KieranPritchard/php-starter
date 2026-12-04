<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact — Dorset Dynamic Divers</title>
    <!-- Bootstrap CSS, custom CSS, and FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="./includes/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <!-- Hero Header -->
    <div class="hero-wrapper d-flex flex-column text-white">
        <?php include __DIR__ . "/includes/partials/navbar.php"; ?>

        <header class="flex-grow-1 d-flex align-items-center justify-content-center text-center py-5 my-md-4">
            <div class="container py-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h1 class="display-3 fw-bold tracking-tight mb-3">
                            Contact
                        </h1>
                        <p class="fs-4 text-light opacity-75 mb-4">
                            Reach out to us
                        </p>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Contact Details Section -->
    <main id="contact" class="flex-grow-1 d-flex align-items-center py-5 bg-light">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="card-body p-0">
                            <div class="mb-4">
                                <h2 class="h3 fw-bold mb-1">Get in touch</h2>
                                <p class="text-muted mb-0">Contact Dorset Dynamic Divers using any of the details below.</p>
                            </div>

                            <ul class="list-group list-group-flush">
                                <li class="list-group-item px-0 py-3 d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-envelope text-dark mt-1" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold">Email</div>
                                        <a href="mailto:info@dorsetdynamicdivers.co.uk" class="text-muted text-decoration-none">
                                            info@dorsetdynamicdivers.co.uk
                                        </a>
                                    </div>
                                </li>

                                <li class="list-group-item px-0 py-3 d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-phone text-dark mt-1" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold">Phone</div>
                                        <a href="tel:+441202000000" class="text-muted text-decoration-none">
                                            01202 000 000
                                        </a>
                                    </div>
                                </li>

                                <li class="list-group-item px-0 py-3 d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-location-dot text-dark mt-1" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold">Location</div>
                                        <div class="text-muted">Bournemouth & Poole coast, Dorset</div>
                                    </div>
                                </li>

                                <li class="list-group-item px-0 py-3 d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-clock text-dark mt-1" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold">Club Nights & Sessions</div>
                                        <div class="text-muted">Wednesdays, 7:00 PM – 9:00 PM</div>
                                    </div>
                                </li>
                            </ul>

                            <hr class="my-4">

                            <p class="text-muted small mb-0">
                                Planning a dive with us? Mention your certification level and preferred dates when you get in touch.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . "/includes/partials/footer.php"; ?>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

    <!-- AJAX Cart Update & Remove Logic -->
    <script src="./includes/js/cart.js"></script>

    <!-- Toast Notifications -->
    <?php include __DIR__ . "/includes/partials/toast.php"; ?>
</body>
</html>
