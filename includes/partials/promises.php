<?php
// Stores the trust strip / guarantee items
$trustItems = array(
    array(
        "icon" => "🚚",
        "title" => "Free UK Delivery",
        "subtitle" => "On all orders over £50"
    ),
    array(
        "icon" => "🔄",
        "title" => "30-Day Returns",
        "subtitle" => "Hassle-free exchanges"
    ),
    array(
        "icon" => "🔒",
        "title" => "Secure Checkout",
        "subtitle" => "256-bit SSL encryption"
    ),
    array(
        "icon" => "💬",
        "title" => "Dedicated Support",
        "subtitle" => "Mon–Sat, 9am–6pm"
    )
);
?>

<section class="py-4 border-bottom bg-white">
  <div class="container">
    <div class="row g-4 text-center text-md-start">
      <?php foreach ($trustItems as $item): ?>
        <div class="col-sm-6 col-lg-3 d-flex align-items-center justify-content-center justify-content-md-start gap-3">
          <span class="fs-2" aria-hidden="true"><?= htmlspecialchars($item["icon"], ENT_QUOTES, 'UTF-8') ?></span>
          <div>
            <h3 class="h6 fw-bold mb-0"><?= htmlspecialchars($item["title"], ENT_QUOTES, 'UTF-8') ?></h3>
            <small class="text-muted"><?= htmlspecialchars($item["subtitle"], ENT_QUOTES, 'UTF-8') ?></small>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>