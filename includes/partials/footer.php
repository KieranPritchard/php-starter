<?php
// Stores the footer page links
$footerPages = array(
    array("name" => "Shipping & Returns", "link" => "shipping.php"),
    array("name" => "Privacy Policy", "link" => "privacy.php"),
    array("name" => "Terms", "link" => "terms.php"),
    array("name" => "Contact", "link" => "contact.php")
);
?>

<footer class="py-4 bg-dark text-light border-top border-secondary border-opacity-25">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
    <span class="fw-bold">BrandStore</span>
    <ul class="nav">
      <?php foreach ($footerPages as $page): ?>
        <li class="nav-item">
          <a href="<?= htmlspecialchars($page["link"], ENT_QUOTES, 'UTF-8') ?>" class="nav-link px-2 text-secondary">
            <?= htmlspecialchars($page["name"], ENT_QUOTES, 'UTF-8') ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <small class="text-secondary">© <?= date('Y') ?> BrandStore. All rights reserved.</small>
  </div>
</footer>