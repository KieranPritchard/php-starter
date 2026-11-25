<?php
// Configurable jumbotron content (override these before including jumbotron.php if needed)
$heroBadge       = $heroBadge ?? "Autumn / Winter Collection";
$heroTitle       = $heroTitle ?? "Everyday essentials, built to last";
$heroSubtitle    = $heroSubtitle ?? "Thoughtfully designed gear, apparel, and workspace goods crafted for daily life.";
$heroBackground  = $heroBackground ?? "https://picsum.photos/1920/1080?random=1";
$heroPrimaryCta  = $heroPrimaryCta ?? array("label" => "Shop New Arrivals", "href" => "#shop");
$heroSecondaryCta = $heroSecondaryCta ?? array("label" => "Browse Categories", "href" => "#categories");
$includeNavbar   = $includeNavbar ?? true;
?>

<style>
  .hero-wrapper {
    background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)),
                url("<?= htmlspecialchars($heroBackground, ENT_QUOTES, 'UTF-8') ?>") center / cover no-repeat;
  }
</style>

<div class="hero-wrapper d-flex flex-column min-vh-100 text-white">
    <?php if ($includeNavbar): ?>
        <?php include 'navbar.php'; ?>
    <?php endif; ?>

    <header class="flex-grow-1 d-flex align-items-center justify-content-center text-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <?php if (!empty($heroBadge)): ?>
                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-2 mb-3">
                        <?= htmlspecialchars($heroBadge, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    <?php endif; ?>

                    <h1 class="display-3 fw-bold mb-3">
                        <?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8') ?>
                    </h1>

                    <?php if (!empty($heroSubtitle)): ?>
                        <p class="fs-4 text-light opacity-75 mb-4">
                        <?= htmlspecialchars($heroSubtitle, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <?php if (!empty($heroPrimaryCta["label"]) && !empty($heroPrimaryCta["href"])): ?>
                        <a href="<?= htmlspecialchars($heroPrimaryCta["href"], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-lg px-4">
                            <?= htmlspecialchars($heroPrimaryCta["label"], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                        <?php endif; ?>

                        <?php if (!empty($heroSecondaryCta["label"]) && !empty($heroSecondaryCta["href"])): ?>
                        <a href="<?= htmlspecialchars($heroSecondaryCta["href"], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-light btn-lg px-4">
                            <?= htmlspecialchars($heroSecondaryCta["label"], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>