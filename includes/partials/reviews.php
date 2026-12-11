<?php
// Stores customer reviews (replace with database records later)
$reviews = array(
    array(
        "name" => "Hannah Clarke",
        "location" => "Bournemouth, UK",
        "product" => "Chrono Minimal Watch",
        "rating" => 5,
        "quote" => "Clean dial, great weight on the wrist, and arrived the very next morning. Easily my favourite everyday watch.",
        "verified" => true
    ),
    array(
        "name" => "Marcus Patel",
        "location" => "Bristol, UK",
        "product" => "Everyday Canvas Pack",
        "rating" => 5,
        "quote" => "Fits my 15-inch laptop, charger, and water bottle with room to spare. The stitching and zips feel built to last.",
        "verified" => true
    ),
    array(
        "name" => "Sophie Reynolds",
        "location" => "London, UK",
        "product" => "Studio ANC Headphones",
        "rating" => 4,
        "quote" => "Super comfortable for long desk sessions and blocks out train noise effortlessly. Battery life is genuinely impressive.",
        "verified" => true
    )
);
?>

<!-- Section for the different reviews -->
    <section id="reviews" class="py-5 bg-light">
        <div class="container py-4">
            <!-- Section Heading -->
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-7">
                    <span class="text-uppercase text-primary fw-semibold small fade-in">Customer Reviews</span>
                    <h2 class="display-6 fw-bold mt-1 mb-2 fade-in">Trusted by everyday customers</h2>
                    <p class="text-muted fs-5 mb-0 fade-in">
                        Rated <strong>4.9 / 5</strong> across verified orders.
                    </p>
                </div>
            </div>

            <!-- 3-Column Review Cards -->
            <div class="row g-4 stagger-row">
                <?php if (empty($reviews)): ?>
                    <div class="col-12">
                        <p class="text-muted mb-0">No reviews yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <?php
                            $rating = max(1, min(5, ($review["rating"] ?? 5)));
                            $stars = str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);
                            $isVerified = ($review["verified"] ?? 0) === 1;

                            $quote = htmlspecialchars($review["quote"]);
                            $name = htmlspecialchars($review["name"]);
                            $location = htmlspecialchars($review["location"]);
                            $product = htmlspecialchars($review["product"]);
                        ?>
                        <div class="col-md-4">
                            <div class="card review-card h-100 border-0 shadow-sm rounded-4 p-4">
                                <div class="card-body d-flex flex-column p-0">
                                    <!-- Star Rating & Verified Badge -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-warning fs-5" aria-label="<?= $rating ?> out of 5 stars">
                                            <?= $stars ?>
                                        </span>
                                        <?php if ($isVerified): ?>
                                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">
                                                Verified Buyer
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Review Quote -->
                                    <p class="text-dark mb-4">
                                        “<?= $quote ?>”
                                    </p>

                                    <!-- Reviewer & Purchased Item -->
                                    <div class="mt-auto pt-3 border-top">
                                        <div class="fw-bold"><?= $name ?></div>
                                        <small class="text-muted d-block">
                                            <?= $location ?> ·
                                            Purchased <em><?= $product ?></em>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
