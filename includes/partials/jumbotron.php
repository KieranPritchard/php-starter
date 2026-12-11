<?php
// Configurable jumbotron content (override these before including jumbotron.php if needed)
$heroTitle        = $heroTitle ?? "Everyday essentials, built to last";
$heroSubtitle     = $heroSubtitle ?? "Thoughtfully designed gear, apparel, and workspace goods crafted for daily life.";
$heroPrimaryCta   = $heroPrimaryCta ?? array("label" => "Learn More", "href" => "#about");
$heroSecondaryCta = $heroSecondaryCta ?? array("label" => "Products", "href" => "#categories");
$includeNavbar    = $includeNavbar ?? true;
?>

<!-- Intro Jumbotron for the header -->
<div class="hero-wrapper d-flex flex-column min-vh-100 text-white">
    <?php if ($includeNavbar): ?>
        <!-- Brings in the header -->
        <?php include __DIR__ . "/includes/partials/navbar.php" ?>
    <?php endif; ?>

    <header class="flex-grow-1 d-flex align-items-center justify-content-center text-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Header -->
                    <h1 class="text-white display-3 fw-bold mb-3 fade-in">
                        <?= htmlspecialchars($heroTitle) ?>
                    </h1>

                    <!-- Subtitle -->
                    <?php if (!empty($heroSubtitle)): ?>
                        <p class="fs-4 text-light opacity-75 mb-4 fade-in">
                            <?= htmlspecialchars($heroSubtitle) ?>
                        </p>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <?php if (!empty($heroPrimaryCta["label"]) && !empty($heroPrimaryCta["href"])): ?>
                            <a href="<?= htmlspecialchars($heroPrimaryCta["href"]) ?>" class="btn btn-primary btn-lg px-4 fade-in">
                                <?= htmlspecialchars($heroPrimaryCta["label"]) ?>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($heroSecondaryCta["label"]) && !empty($heroSecondaryCta["href"])): ?>
                            <a href="<?= htmlspecialchars($heroSecondaryCta["href"]) ?>" class="btn btn-outline-primary btn-lg px-4 fade-in">
                                <?= htmlspecialchars($heroSecondaryCta["label"]) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>
