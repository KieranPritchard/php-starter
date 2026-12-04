<?php 
    // Starts a new session
    session_start();
    
    // Brings in the needed functions
    require __DIR__ . "/includes/php/db.php";
    require __DIR__ . "/includes/php/content_schema.php";

    // Checks if the admin is logged in
    $stmt = $db->prepare("SELECT * FROM roles WHERE id = ?");
    $stmt->execute([htmlspecialchars($_SESSION["role_id"])]);

    // Stores the user role
    $user_role = $stmt->fetch();

    if ($user_role["role_name"] !== "admin") {
        header("location: login.php");
        exit();
    }

    // Gets the tables
    $tables = cm_get_tables($db);

    // Extracts the active section
    $active_section = $_GET['section'] ?? ($tables[0] ?? '');
    if (!in_array($active_section, $tables, true)) {
        $active_section = $tables[0] ?? '';
    }

    // Extracts the fields and column names
    $fields = $active_section !== '' ? cm_get_table_columns($db, $active_section) : array();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database CM — BrandStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/includes/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <!-- Displays the admin header -->
    <div class="admin-header">
        <?php include __DIR__ . "/includes/partials/navbar.php" ?>
    </div>

    <!-- =========================================================
       CENTERED FORM CARD
       ========================================================= -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="card-body p-0">
                            <div class=" mb-4">
                                <h1 class="h3 fw-bold mb-1">Add New Row</h1>
                                <p class="text-muted mb-0">Add a new form</p>
                            </div>

                            <form action="./includes/php/add_item.php?section=<?= $active_section ?>" method="post">
                                <!-- Iterates over the fields -->
                                <?php foreach ($fields as $field): ?>
                                    <div class="mb-3">
                                        <label for="<?= $field["name"] ?>" class="form-label fw-semibold"><?= $field["label"] ?></label>
                                        <input 
                                            class="form-control"
                                            type="<?= $field["type"] ?>" 
                                            name="<?= $field["name"] ?>"
                                            placeholder="Please enter a <?= $field["label"] ?>"
                                            required
                                        >
                                    </div>
                                <?php endforeach; ?>
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                                    Add New Item
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . "/includes/partials/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php include __DIR__ . "/includes/partials/toast.php" ?>
    <script src="./includes/js/cms.js"></script>
</body>
</html>