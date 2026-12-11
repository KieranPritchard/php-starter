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

<!-- Section for the different shop categories -->
<section id="categories" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5 fade-in">
            <h2 class="display-6 fw-bold fade-in">Shop by Category</h2>
            <p class="text-muted fs-5 fade-in">Curated collections built for everyday durability.</p>
        </div>

        <div class="row g-4 stagger-row">
            <!-- Iterates over the categories -->
            <?php foreach ($categories as $category): ?>
                <?php $count = $category["count"]; ?>
                <div class="col-md-4">
                    <!-- Generates the category card -->
                    <a 
                        href="<?= htmlspecialchars($category["link"]) ?>"
                        class="card category-card text-white border-0 rounded-4 overflow-hidden shadow-sm text-decoration-none fade-in"
                    >
                        <!-- Displays the image -->
                        <img 
                            src="<?= htmlspecialchars($category["image"]) ?>"
                            class="card-img object-fit-cover"
                            style="height: 360px;"
                            alt="<?= htmlspecialchars($category["name"]) ?>"
                        >
                        <!-- Displays the overlay -->
                        <div 
                            class="card-img-overlay d-flex flex-column justify-content-end p-4"
                            style="background: linear-gradient(to top, rgba(15, 23, 42, 0.8), transparent 60%);"
                        >
                            <h3 class="h4 fw-bold mb-1 text-white"><?= htmlspecialchars($category["name"]) ?></h3>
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
