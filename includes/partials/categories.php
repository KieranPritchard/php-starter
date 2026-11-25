<?php
// Stores the shop categories
$categories = array(
    array(
        "name" => "Apparel",
        "count" => 42,
        "image" => "https://picsum.photos/600/700?random=21",
        "link" => "shop.php?category=apparel"
    ),
    array(
        "name" => "Tech & Gear",
        "count" => 28,
        "image" => "https://picsum.photos/600/700?random=22",
        "link" => "shop.php?category=tech-gear"
    ),
    array(
        "name" => "Home & Workspace",
        "count" => 35,
        "image" => "https://picsum.photos/600/700?random=23",
        "link" => "shop.php?category=home-workspace"
    )
);
?>

<section id="categories" class="py-5">
  <div class="container py-4">
    <div class="text-center mb-5">
      <h2 class="display-6 fw-bold">Shop by Category</h2>
      <p class="text-muted fs-5">Curated collections built for everyday durability.</p>
    </div>

    <div class="row g-4">
      <?php foreach ($categories as $category): ?>
        <?php $count = (int) $category["count"]; ?>
        <div class="col-md-4">
          <a href="<?= htmlspecialchars($category["link"], ENT_QUOTES, 'UTF-8') ?>"
             class="card category-card text-white border-0 rounded-4 overflow-hidden shadow-sm text-decoration-none">
            <img src="<?= htmlspecialchars($category["image"], ENT_QUOTES, 'UTF-8') ?>"
                 class="card-img object-fit-cover"
                 style="height: 360px;"
                 alt="<?= htmlspecialchars($category["name"], ENT_QUOTES, 'UTF-8') ?>">
            <div class="card-img-overlay d-flex flex-column justify-content-end p-4"
                 style="background: linear-gradient(to top, rgba(15, 23, 42, 0.8), transparent 60%);">
              <h3 class="h4 fw-bold mb-1"><?= htmlspecialchars($category["name"], ENT_QUOTES, 'UTF-8') ?></h3>
              <span class="small text-light opacity-75">
                <?= $count ?> <?= $count === 1 ? "Product" : "Products" ?> &rarr;
              </span>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>