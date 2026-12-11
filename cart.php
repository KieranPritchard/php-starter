<?php 
    // Starts a new session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Brings in the database
    require __DIR__ . "/includes/php/db.php";

    // Extracts the catalog from the database
    $stmt = $db->prepare("SELECT * FROM products WHERE quantity > 0");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Indexes products by integer ID so $catalog[$id] resolves to the right row
    $catalog = array();
    foreach ($rows as $row) {
        $catalog[$row["id"]] = $row;
    }
    
    // Prepares the cart pages variables
    $cart_items = $_SESSION['cart'] ?? array();
    $subtotal = 0.00;
    $free_shipping_threshold = 50.00;

    // Adds the card items prices to the subtotal
    foreach ($cart_items as $id => $qty) {
        if (!isset($catalog[$id]) || $qty <= 0) {
            unset($cart_items[$id]);
        } else {
            $subtotal += $catalog[$id]['price'] * $qty;
        }
    }

    // Returns the subototal and total
    $shipping = ($subtotal === 0.00 || $subtotal >= $free_shipping_threshold) ? 0.00 : 4.99;
    $total = $subtotal + $shipping;
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dorset Dynamic Diving | Your Cart</title>
    <?php include __DIR__ . "/includes/partials/stylesheets.php" ?>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- HEADER & NAVIGATION BAR -->
    <div class="page-header text-white">
        <?php include __DIR__ . "/includes/partials/navbar.php" ?>
    </div>

    <!--SHOPPING CART CONTENT-->
    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-2">
                <div>
                    <h1 class="h2 fw-bold mb-0">Shopping Cart</h1>
                    <small class="text-muted">Free UK delivery on orders over £<?= number_format($free_shipping_threshold, 2) ?></small>
                </div>
                <a href="index.php#shop" class="btn btn-outline-dark btn-sm">&larr; Continue Shopping</a>
            </div>

            <!-- Empty Cart State (toggled via JS when last item is removed) -->
            <div id="empty-cart-state" class="card border-0 shadow-sm rounded-4 p-5 text-center <?= empty($cart_items) ? '' : 'd-none' ?>">
                <div class="card-body">
                    <h2 class="h4 fw-bold mb-2">Your cart is currently empty</h2>
                    <p class="text-muted mb-4">Explore our latest arrivals and add items to get started.</p>
                    <a href="index.php#shop" class="btn btn-dark px-4">Browse Products</a>
                </div>
            </div>

            <!-- Populated Cart Layout -->
            <div id="cart-content" class="row g-4 <?= empty($cart_items) ? 'd-none' : '' ?>">
                <!-- Cart Items List -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush" id="cart-items-list">
                                <?php foreach ($cart_items as $id => $qty): ?>
                                    <?php
                                        $product = $catalog[$id];
                                        $qty = $qty;
                                        $line_total = $product['price'] * $qty;
                                    ?>
                                    <div class="list-group-item p-4 cart-item-row" data-product-id="<?= $id ?>">
                                        <div class="row align-items-center g-3">
                                            <!-- Thumbnail -->
                                            <div class="col-3 col-sm-2">
                                                <img 
                                                    src="<?= htmlspecialchars($product['image']) ?>"
                                                    class="img-fluid rounded-3 object-fit-cover w-100"
                                                    style="height: 80px;"
                                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                                >
                                            </div>

                                            <!-- Product Info -->
                                            <div class="col-9 col-sm-4">
                                                <small class="text-muted d-block"><?= htmlspecialchars($product['category']) ?></small>
                                                <h2 class="h6 fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h2>
                                                <span class="text-muted small">£<?= number_format($product['price'], 2) ?> each</span>
                                            </div>

                                            <!-- Quantity Controls -->
                                            <div class="col-6 col-sm-3">
                                                <div class="input-group input-group-sm" style="max-width: 120px;">
                                                    <button type="button" class="btn btn-outline-secondary qty-btn" data-delta="-1" aria-label="Decrease quantity">&minus;</button>
                                                    <input 
                                                        type="number"
                                                        class="form-control text-center qty-input"
                                                        value="<?= $qty ?>"
                                                        min="1"
                                                        aria-label="Quantity"
                                                    >
                                                    <button type="button" class="btn btn-outline-secondary qty-btn" data-delta="1" aria-label="Increase quantity">+</button>
                                                </div>
                                            </div>

                                            <!-- Line Total + Remove -->
                                            <div class="col-6 col-sm-3 text-end">
                                                <div class="fw-bold fs-6 line-total">£<?= number_format($line_total, 2) ?></div>
                                                <button type="button" class="btn btn-link btn-sm text-danger text-decoration-none p-0 remove-item-btn">
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="card-body p-0">
                            <h2 class="h5 fw-bold mb-4">Order Summary</h2>

                            <!-- Subtotal -->
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold" id="cart-subtotal">£<?= number_format($subtotal, 2) ?></span>
                            </div>
                            
                            <!-- Shipping -->
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Shipping</span>
                                <span class="fw-semibold" id="cart-shipping">
                                    <?= $shipping === 0.00 ? 'Free' : '£' . number_format($shipping, 2) ?>
                                </span>
                            </div>

                            <hr>

                            <!-- Total -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-4" id="cart-total">£<?= number_format($total, 2) ?></span>
                            </div>

                            <a href="./includes/php/checkout.php" class="btn btn-dark btn-lg w-100 fw-semibold">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!--FOOTER-->
    <?php include __DIR__ . '/includes/partials/footer.php'; ?>

    <?php include __DIR__ . '/includes/partials/toast.php'; ?>
    <?php include __DIR__ . "/includes/partials/animation_scripts.php"; ?>

    <!-- AJAX Cart Update & Remove Logic -->
    <script src="./includes/js/cart.js"></script>
    <script src="./includes/js/addToCart.js"></script>
</body>
</html>
