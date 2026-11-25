<?php
// Stores the featured products
$featuredProducts = array(
    array(
        "id" => 1,
        "name" => "Chrono Minimal Watch",
        "category" => "Accessories",
        "image" => "https://picsum.photos/500/500?random=11",
        "price" => "£89.00",
        "compare_at" => "£120.00",
        "badge" => "Sale",
        "badge_class" => "bg-danger"
    ),
    array(
        "id" => 2,
        "name" => "Everyday Canvas Pack",
        "category" => "Bags",
        "image" => "https://picsum.photos/500/500?random=12",
        "price" => "£64.00",
        "compare_at" => null,
        "badge" => "Bestseller",
        "badge_class" => "bg-dark"
    ),
    array(
        "id" => 3,
        "name" => "Studio ANC Headphones",
        "category" => "Audio",
        "image" => "https://picsum.photos/500/500?random=13",
        "price" => "£149.00",
        "compare_at" => null,
        "badge" => null,
        "badge_class" => "bg-dark"
    ),
    array(
        "id" => 4,
        "name" => "Matte Stoneware Mug",
        "category" => "Homeware",
        "image" => "https://picsum.photos/500/500?random=14",
        "price" => "£18.00",
        "compare_at" => null,
        "badge" => null,
        "badge_class" => "bg-dark"
    )
);
?>

<section id="shop" class="py-5 bg-light">
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
      <div>
        <span class="text-uppercase text-primary fw-semibold small">New Arrivals</span>
        <h2 class="display-6 fw-bold mb-0">Featured Products</h2>
      </div>
      <a href="shop.php" class="btn btn-outline-dark mt-3 mt-md-0">View All Products &rarr;</a>
    </div>

    <div class="row g-4">
      <?php foreach ($featuredProducts as $product): ?>
        <div class="col-sm-6 col-lg-3">
          <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="position-relative">
              <img src="<?= htmlspecialchars($product["image"], ENT_QUOTES, 'UTF-8') ?>"
                   class="card-img-top object-fit-cover"
                   style="height: 240px;"
                   alt="<?= htmlspecialchars($product["name"], ENT_QUOTES, 'UTF-8') ?>">
              <?php if (!empty($product["badge"])): ?>
                <span class="badge <?= htmlspecialchars($product["badge_class"], ENT_QUOTES, 'UTF-8') ?> position-absolute top-0 start-0 m-3">
                  <?= htmlspecialchars($product["badge"], ENT_QUOTES, 'UTF-8') ?>
                </span>
              <?php endif; ?>
            </div>
            <div class="card-body d-flex flex-column">
              <small class="text-muted"><?= htmlspecialchars($product["category"], ENT_QUOTES, 'UTF-8') ?></small>
              <h3 class="h6 fw-bold mt-1"><?= htmlspecialchars($product["name"], ENT_QUOTES, 'UTF-8') ?></h3>
              <div class="mt-auto pt-2">
                <span class="fw-bold fs-5 text-dark"><?= htmlspecialchars($product["price"], ENT_QUOTES, 'UTF-8') ?></span>
                <?php if (!empty($product["compare_at"])): ?>
                  <span class="text-muted text-decoration-line-through small ms-2">
                    <?= htmlspecialchars($product["compare_at"], ENT_QUOTES, 'UTF-8') ?>
                  </span>
                <?php endif; ?>
              </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3">
              <button type="button" class="btn btn-dark w-100" data-product-id="<?= (int) $product["id"] ?>">
                Add to Cart
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>