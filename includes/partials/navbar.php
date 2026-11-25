<?php
// Stores the page links
$pages = array(
    array("name" => "Home", "link" => "index.php"),
    array("name" => "Shop", "link" => "shop.php"),
    array("name" => "Categories", "link" => "categories.php"),
    array("name" => "Contact", "link" => "contact.php")
);
?>

<style>
  /* Solid dark backdrop for collapsed mobile nav menu over hero/image backgrounds */
  @media (max-width: 991.98px) {
    .navbar-collapse.show,
    .navbar-collapse.collapsing {
      background-color: rgba(15, 23, 42, 0.95);
      padding: 1rem;
      border-radius: 0.75rem;
      margin-top: 0.5rem;
    }
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="index.php">BrandName</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <?php foreach ($pages as $page): ?>
          <?php $isActive = (basename($_SERVER["PHP_SELF"]) === basename($page["link"])); ?>
          <li class="nav-item">
            <a class="nav-link<?= $isActive ? " active" : "" ?>" href="<?= htmlspecialchars($page["link"], ENT_QUOTES, 'UTF-8') ?>">
              <?= htmlspecialchars($page["name"], ENT_QUOTES, 'UTF-8') ?>
            </a>
          </li>
        <?php endforeach; ?>
        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
          <a href="cart.php" class="btn btn-outline-light btn-sm px-3">
            Cart <span class="badge bg-primary ms-1">0</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>