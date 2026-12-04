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
    $column_names = array_keys($fields);

    // Extracts the query
    $search_query = trim($_GET['q'] ?? '');
    $params = array();
    $rows = array();

    // Builds the active section
    if ($active_section !== '') {
        // Gets the columns
        $selectCols = array_merge(array('id'), $column_names);
        $sql = "SELECT `" . implode('`, `', $selectCols) . "` FROM `{$active_section}` WHERE 1=1";

        // Checks for a query
        if ($search_query !== '') {
            $textCols = array_filter($fields, fn($f) => in_array($f['type'], array('text', 'email', 'url'), true));
            if (!empty($textCols)) {
                $likes = array();
                foreach (array_keys($textCols) as $i => $col) {
                    $ph = ":s{$i}";
                    $likes[] = "`{$col}` LIKE {$ph}";
                    $params[$ph] = '%' . $search_query . '%';
                }
                $sql .= " AND (" . implode(' OR ', $likes) . ")";
            }
        }

        $sql .= " ORDER BY `id` DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
    }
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

    <main class="flex-grow-1 py-5">
        <div class="container-fluid px-lg-5">
            <!-- Top Header & Action Buttons -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h1 class="h2 fw-bold mb-0">
                        <?= $active_section !== '' ? htmlspecialchars(ucfirst(str_replace('_', ' ', $active_section))) : 'No Tables Yet' ?>
                    </h1>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php if ($active_section !== ''): ?>
                        <a href="admin_edit.php?section=<?= urlencode($active_section) ?>" class="btn btn-dark px-4 fw-semibold">
                            + Add New Row
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Auto-Fetched Table Tabs -->
            <?php if (!empty($tables)): ?>
                <ul class="nav nav-pills mb-4 gap-2 flex-wrap">
                    <?php foreach ($tables as $tbl): ?>
                        <li class="nav-item">
                            <a href="cms.php?section=<?= urlencode($tbl) ?>"
                               class="nav-link <?= $active_section === $tbl ? 'active bg-dark' : 'bg-white text-dark border' ?>">
                                <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $tbl))) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Search Bar -->
            <?php if ($active_section !== ''): ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                    <form action="admin-cm.php" method="get" class="row g-2 align-items-center">
                        <input type="hidden" name="section" value="<?= htmlspecialchars($active_section) ?>">
                        <div class="col-sm-9">
                            <input type="search"
                                   class="form-control"
                                   name="q"
                                   placeholder="Search <?= htmlspecialchars($active_section) ?>..."
                                   value="<?= htmlspecialchars($search_query) ?>">
                        </div>
                        <div class="col-sm-3 d-flex gap-2">
                            <button type="submit" class="btn btn-dark w-100">Search</button>
                            <?php if ($search_query !== ''): ?>
                                <a href="cms.php?section=<?= urlencode($active_section) ?>" class="btn btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Inline-Editable Table -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <!-- Displays the table headings -->
                                <tr>
                                    <th class="ps-4" style="width: 75px;">ID</th>
                                    <?php foreach ($fields as $field): ?>
                                        <th><?= htmlspecialchars($field['label']) ?></th>
                                    <?php endforeach; ?>
                                    <th class="text-end pe-4" style="width: 210px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Displays the table rows -->
                                <?php if (empty($rows)): ?>
                                    <tr>
                                        <td colspan="<?= count($fields) + 2 ?>" class="text-center py-5 text-muted">
                                            No rows in <strong><?= htmlspecialchars($active_section) ?></strong> yet. Click <strong>+ Add New Row</strong> to create one.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rows as $row): ?>
                                        <?php $rowId = (int) $row['id']; ?>
                                        <tr data-row-id="<?= $rowId ?>" data-section="<?= htmlspecialchars($active_section) ?>">
                                            <td class="ps-4 text-muted fw-semibold">#<?= $rowId ?></td>
                                            
                                            <!-- Generates the custom fields -->
                                            <?php foreach ($fields as $col_name => $field): ?>
                                                <?php $val = $row[$col_name] ?? ''; ?>
                                                <td>
                                                    <!-- Checks to generate a status or normal field -->
                                                    <?php if ($field['type'] === 'select' && $col_name === 'status'): ?>
                                                        <select 
                                                            class="form-select form-select-sm table-cell-input inline-field"
                                                            data-col="status"
                                                            aria-label="<?= htmlspecialchars($field['label']) ?>"
                                                        >
                                                            <?php foreach (array('published' => 'Published', 'draft' => 'Draft', 'archived' => 'Archived') as $optVal => $optLabel): ?>
                                                                <option value="<?= $optVal ?>" <?= $val === $optVal ? 'selected' : '' ?>>
                                                                    <?= $optLabel ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    <?php else: ?>
                                                        <input 
                                                            type="<?= htmlspecialchars($field['type']) ?>"
                                                            class="form-control form-control-sm table-cell-input inline-field"
                                                            data-col="<?= htmlspecialchars($col_name) ?>"
                                                            value="<?= htmlspecialchars((string) $val) ?>"
                                                            <?= !empty($field['step']) ? 'step="' . htmlspecialchars($field['step']) . '"' : '' ?>
                                                            aria-label="<?= htmlspecialchars($field['label']) ?>"
                                                        >
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                            
                                            <!-- Actions column -->
                                            <td class="text-end pe-4 text-nowrap">
                                                <button type="button" class="btn btn-sm btn-success save-row-btn me-1">
                                                    Save
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-row-btn">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <!-- Displays if there are not any labels -->
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <h2 class="h5 fw-bold mb-2">No database tables found</h2>
                    <p class="text-muted mb-3">Click <strong>+ New Table</strong> above to create your first table.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include __DIR__ . "/includes/partials/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php include __DIR__ . "/includes/partials/toast.php" ?>
    <script src="./includes/js/cms.js"></script>
    
    <!-- AJAX Cart Update & Remove Logic -->
    <script src="./includes/js/cart.js"></script>
</body>
</html>