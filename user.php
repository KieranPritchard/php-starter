<?php 
    // Starts a new session
    session_start();

    // Brings in the database connection
    require __DIR__ . "/includes/php/db.php";

    // Redirects if the user is not logged in
    if (!isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] !== true) {
        header("Location: login.php");
        exit;
    }

    // Stores the user id
    $user_id = (int) $_SESSION["user_id"];

    // Stores the user details
    $user_stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $user_stmt->execute([$user_id]);
    $user = $user_stmt->fetch();

    // Fetch recent orders / bookings
    $orders_stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 5");
    $orders_stmt->execute([$user_id]);
    $orders = $orders_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | Dorset Dynamic Divers</title>
    <!-- Bootstrap css and custom css file -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="./includes/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="bg-light">
    <!-- Hero Header -->
    <div class="hero-wrapper d-flex flex-column text-white">
        <?php include __DIR__ . "/includes/partials/navbar.php" ?>

        <header class="flex-grow-1 d-flex align-items-center justify-content-center text-center py-5 my-md-4">
            <div class="container py-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <span class="text-uppercase text-primary fw-semibold small" style="letter-spacing: 0.08em;">
                            Diver Portal
                        </span>
                        <h1 class="display-4 fw-bold tracking-tight mt-2 mb-3">
                            Welcome back, <?= htmlspecialchars($user["first_name"] ?? "Diver") ?>
                        </h1>
                        <p class="fs-5 text-light opacity-75 mb-0">
                            Manage your profile, dive certification details, membership, and orders
                        </p>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Main Dashboard Section -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="row g-4">

                <!-- Left Sidebar: Diver Summary Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
                        <div class="card-body p-4 text-center">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fa-solid fa-mask-snorkel fa-2x"></i>
                            </div>
                            <h2 class="h5 fw-bold text-dark mb-1">
                                <?= htmlspecialchars($user["full_name"]) ?>
                            </h2>
                            <p class="text-muted small mb-3">
                                <?= htmlspecialchars($user["email"] ?? "") ?>
                            </p>

                            <hr class="my-3">

                            <div class="text-start small">
                                <div class="d-flex justify-content-between py-1">
                                    <span class="text-muted">Member Since</span>
                                    <span class="fw-semibold text-dark">
                                        <?= !empty($user["created_at"]) ? htmlspecialchars(date("M Y", strtotime($user["created_at"]))) : "—" ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-transparent border-0 p-4 pt-0">
                            <a href="logout.php" class="btn btn-outline-danger rounded-3 py-2 fw-semibold w-100">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Log Out
                            </a>
                        </div>
                    </div>

                    <!-- Quick Navigation -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <div class="list-group list-group-flush">
                            <a href="#account-details" class="list-group-item list-group-item-action py-3 px-4 fw-semibold">
                                <i class="fa-solid fa-user me-2 text-primary"></i> Personal Details
                            </a>
                            <a href="#order-history" class="list-group-item list-group-item-action py-3 px-4 fw-semibold">
                                <i class="fa-solid fa-bag-shopping me-2 text-primary"></i> Orders & Trips
                            </a>
                            <a href="#security" class="list-group-item list-group-item-action py-3 px-4 fw-semibold">
                                <i class="fa-solid fa-lock me-2 text-primary"></i> Password & Security
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Forms & Orders -->
                <div class="col-lg-8">

                    <!-- Personal Details Card -->
                    <div id="account-details" class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                        <div class="card-body p-4">
                            <span class="text-uppercase text-primary fw-semibold small" style="letter-spacing: 0.08em;">Profile</span>
                            <h3 class="h4 fw-bold mt-1 mb-4">Personal Details</h3>

                            <form action="includes/php/update_profile.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-semibold small">Full Name</label>
                                        <input type="text" class="form-control rounded-3" id="name" name="name" value="<?= htmlspecialchars($user["full_name"] ?? "") ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold small">Email Address</label>
                                        <input type="email" class="form-control rounded-3" id="email" name="email" value="<?= htmlspecialchars($user["email"] ?? "") ?>" required>
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-dark rounded-3 px-4 py-2 fw-semibold">
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Order & Trip History Card -->
                    <div id="order-history" class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <span class="text-uppercase text-primary fw-semibold small" style="letter-spacing: 0.08em;">Activity</span>
                                    <h3 class="h4 fw-bold mt-1 mb-0">Recent Orders & Trip Bookings</h3>
                                </div>
                                <a href="products.php" class="btn btn-outline-dark rounded-pill btn-sm px-3">
                                    Browse Shop
                                </a>
                            </div>

                            <?php if (!empty($orders)): ?>
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="small text-uppercase text-muted">Order #</th>
                                                <th class="small text-uppercase text-muted">Items</th>
                                                <th class="small text-uppercase text-muted">Date</th>
                                                <th class="small text-uppercase text-muted">Total</th>
                                                <th class="small text-uppercase text-muted">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orders as $order): ?>
                                                <tr>
                                                    <td class="fw-semibold"><?= htmlspecialchars($order["order_number"]) ?></td>
                                                    <td><?= htmlspecialchars($order["item_summary"]) ?></td>
                                                    <td class="text-muted small"><?= htmlspecialchars(date("d M Y", strtotime($order["created_at"]))) ?></td>
                                                    <td class="fw-bold"><?= htmlspecialchars($order["total"]) ?></td>
                                                    <td>
                                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                                            <?= htmlspecialchars($order["status"]) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <p class="text-muted mb-3">You haven't placed any orders or booked any dive trips yet.</p>
                                    <a href="products.php" class="btn btn-primary rounded-3 px-4 fw-semibold">
                                        Explore Products & Trips
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Change Password Card -->
                    <div id="security" class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <span class="text-uppercase text-primary fw-semibold small" style="letter-spacing: 0.08em;">Security</span>
                            <h3 class="h4 fw-bold mt-1 mb-4">Change Password</h3>

                            <form action="includes/php/update_password.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="current_password" class="form-label fw-semibold small">Current Password</label>
                                        <input type="password" class="form-control rounded-3" id="current_password" name="current_password" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="new_password" class="form-label fw-semibold small">New Password</label>
                                        <input type="password" class="form-control rounded-3" id="new_password" name="new_password" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="confirm_password" class="form-label fw-semibold small">Confirm Password</label>
                                        <input type="password" class="form-control rounded-3" id="confirm_password" name="confirm_password" required>
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-dark rounded-3 px-4 py-2 fw-semibold">
                                        Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . "/includes/partials/footer.php" ?>

    <!-- Bootstrap javascript bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

    <?php include __DIR__ . "/includes/partials/toast.php" ?>

    <!-- AJAX Cart Update & Remove Logic -->
    <script src="./includes/js/cart.js"></script>
</body>
</html>