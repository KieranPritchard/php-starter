<?php
// Stores all the items for the promises
    $items = [
        ["icon" => "bi bi-truck", "title" => "Free UK Delivery", "subtitle" => "On all orders over £50"],
        ["icon" => "bi bi-alarm", "title" => "30-Day Returns", "subtitle" => "Hassle-free exchanges" ],
        ["icon" => "bi bi-shop", "title" => "Stock", "subtitle" => "We offer a range of diving products"],
        ["icon" => "bi bi-hand-thumbs-up", "title" => "Dedicated Support", "subtitle" => "Mon-Sat, 9am-10pm"]
    ];
?>

<!-- Section for the company promises -->
<section id="about" class="py-4 border-bottom bg-white">
    <div class="container">
        <div class="row g-4 text-center text-md-start stagger-row">
            <?php foreach ($items as $item): ?>
                <div class="col-sm-6 col-lg-3 d-flex align-items-center justify-content-center justify-content-md-start gap-3 fade-in">
                    <span class="promise-icon fs-2" aria-hidden="true"><i class="<?= $item["icon"] ?>"></i></span>
                    <div>
                        <h3 class="h6 fw-bold mb-0"><?= htmlspecialchars($item["title"]) ?></h3>
                        <small class="text-muted"><?= htmlspecialchars($item["subtitle"]) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
