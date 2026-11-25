<?php
    session_start();
    require_once 'db.php';
    require_once 'cm-schema.php';

    $tables = cm_get_tables($pdo);

    $activeSection = $_GET['section'] ?? ($tables[0] ?? '');
    if (!in_array($activeSection, $tables, true)) {
        $activeSection = $tables[0] ?? '';
    }

    $fields = $activeSection !== '' ? cm_get_table_columns($pdo, $activeSection) : array();
    $colNames = array_keys($fields);

    $searchQuery = trim($_GET['q'] ?? '');
    $params = array();
    $rows = array();

    if ($activeSection !== '') {
        $selectCols = array_merge(array('id'), $colNames);
        $sql = "SELECT `" . implode('`, `', $selectCols) . "` FROM `{$activeSection}` WHERE 1=1";

        if ($searchQuery !== '') {
            $textCols = array_filter($fields, fn($f) => in_array($f['type'], array('text', 'email', 'url'), true));
            if (!empty($textCols)) {
                $likes = array();
                foreach (array_keys($textCols) as $i => $col) {
                    $ph = ":s{$i}";
                    $likes[] = "`{$col}` LIKE {$ph}";
                    $params[$ph] = '%' . $searchQuery . '%';
                }
                $sql .= " AND (" . implode(' OR ', $likes) . ")";
            }
        }

        $sql .= " ORDER BY `id` DESC";
        $stmt = $pdo->prepare($sql);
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
    <style>
        .admin-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
        .table-cell-input {
            min-width: 130px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <div class="admin-header">
        <?php include 'navbar.php'; ?>
    </div>

    <main class="flex-grow-1 py-5">
        <div class="container-fluid px-lg-5">
            <!-- Top Header & Action Buttons -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-2 mb-2">
                        Database &amp; Content Manager
                    </span>
                    <h1 class="h2 fw-bold mb-0">
                        <?= $activeSection !== '' ? htmlspecialchars(ucfirst(str_replace('_', ' ', $activeSection)), ENT_QUOTES, 'UTF-8') : 'No Tables Yet' ?>
                    </h1>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button"
                            class="btn btn-outline-dark px-3 fw-semibold"
                            data-bs-toggle="modal"
                            data-bs-target="#newTableModal">
                        + New Table
                    </button>
                    <?php if ($activeSection !== ''): ?>
                        <a href="admin-edit.php?section=<?= urlencode($activeSection) ?>" class="btn btn-dark px-4 fw-semibold">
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
                            <a href="admin-cm.php?section=<?= urlencode($tbl) ?>"
                               class="nav-link <?= $activeSection === $tbl ? 'active bg-dark' : 'bg-white text-dark border' ?>">
                                <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $tbl)), ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Search Bar -->
            <?php if ($activeSection !== ''): ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                    <form action="admin-cm.php" method="get" class="row g-2 align-items-center">
                        <input type="hidden" name="section" value="<?= htmlspecialchars($activeSection, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="col-sm-9">
                            <input type="search"
                                   class="form-control"
                                   name="q"
                                   placeholder="Search <?= htmlspecialchars($activeSection, ENT_QUOTES, 'UTF-8') ?>..."
                                   value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="col-sm-3 d-flex gap-2">
                            <button type="submit" class="btn btn-dark w-100">Search</button>
                            <?php if ($searchQuery !== ''): ?>
                                <a href="admin-cm.php?section=<?= urlencode($activeSection) ?>" class="btn btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Inline-Editable Table -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 75px;">ID</th>
                                    <?php foreach ($fields as $field): ?>
                                        <th><?= htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8') ?></th>
                                    <?php endforeach; ?>
                                    <th class="text-end pe-4" style="width: 210px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rows)): ?>
                                    <tr>
                                        <td colspan="<?= count($fields) + 2 ?>" class="text-center py-5 text-muted">
                                            No rows in <strong><?= htmlspecialchars($activeSection, ENT_QUOTES, 'UTF-8') ?></strong> yet. Click <strong>+ Add New Row</strong> to create one.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rows as $row): ?>
                                        <?php $rowId = (int) $row['id']; ?>
                                        <tr data-row-id="<?= $rowId ?>" data-section="<?= htmlspecialchars($activeSection, ENT_QUOTES, 'UTF-8') ?>">
                                            <td class="ps-4 text-muted fw-semibold">#<?= $rowId ?></td>

                                            <?php foreach ($fields as $colName => $field): ?>
                                                <?php $val = $row[$colName] ?? ''; ?>
                                                <td>
                                                    <?php if ($field['type'] === 'select' && $colName === 'status'): ?>
                                                        <select class="form-select form-select-sm table-cell-input inline-field"
                                                                data-col="status"
                                                                aria-label="<?= htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8') ?>">
                                                            <?php foreach (array('published' => 'Published', 'draft' => 'Draft', 'archived' => 'Archived') as $optVal => $optLabel): ?>
                                                                <option value="<?= $optVal ?>" <?= $val === $optVal ? 'selected' : '' ?>>
                                                                    <?= $optLabel ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    <?php else: ?>
                                                        <input type="<?= htmlspecialchars($field['type'], ENT_QUOTES, 'UTF-8') ?>"
                                                               class="form-control form-control-sm table-cell-input inline-field"
                                                               data-col="<?= htmlspecialchars($colName, ENT_QUOTES, 'UTF-8') ?>"
                                                               value="<?= htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8') ?>"
                                                               <?= !empty($field['step']) ? 'step="' . htmlspecialchars($field['step'], ENT_QUOTES, 'UTF-8') . '"' : '' ?>
                                                               aria-label="<?= htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>

                                            <td class="text-end pe-4 text-nowrap">
                                                <button type="button" class="btn btn-sm btn-success save-row-btn me-1">
                                                    Save
                                                </button>
                                                <a href="admin-edit.php?section=<?= urlencode($activeSection) ?>&amp;id=<?= $rowId ?>"
                                                   class="btn btn-sm btn-outline-dark me-1">
                                                    Edit
                                                </a>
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
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <h2 class="h5 fw-bold mb-2">No database tables found</h2>
                    <p class="text-muted mb-3">Click <strong>+ New Table</strong> above to create your first table.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- =========================================================
         NEW TABLE MODAL
         ========================================================= -->
    <div class="modal fade" id="newTableModal" tabindex="-1" aria-labelledby="newTableModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <form id="createTableForm" action="cm-api.php" method="post">
                    <div class="modal-header border-0 pb-0">
                        <div>
                            <h2 class="modal-title h5 fw-bold mb-0" id="newTableModalLabel">Create New Database Table</h2>
                            <small class="text-muted">An auto-increment <code>id</code> primary key is added automatically.</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="newTableName" class="form-label fw-semibold">Table Name</label>
                            <input type="text"
                                   class="form-control"
                                   id="newTableName"
                                   name="table_name"
                                   pattern="[a-z0-9_]+"
                                   placeholder="e.g. promotions or collections"
                                   required>
                            <div class="form-text">Lowercase letters, numbers, and underscores only.</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold">Columns</span>
                            <button type="button" id="addColumnBtn" class="btn btn-sm btn-outline-dark">+ Add Column</button>
                        </div>

                        <div id="columnsBuilder" class="d-flex flex-column gap-2">
                            <div class="row g-2 column-row">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm col-name" placeholder="column_name (e.g. title)" pattern="[a-z0-9_]+" required>
                                </div>
                                <div class="col-4">
                                    <select class="form-select form-select-sm col-type">
                                        <option value="VARCHAR(255)">Text (VARCHAR 255)</option>
                                        <option value="TEXT">Long Text (TEXT)</option>
                                        <option value="INT">Integer (INT)</option>
                                        <option value="DECIMAL(10,2)">Price / Decimal (10,2)</option>
                                    </select>
                                </div>
                                <div class="col-2 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-col-btn" aria-label="Remove column">&times;</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="createTableSubmitBtn" class="btn btn-dark fw-semibold px-4">Create Table</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <?php include 'toast-echo.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            async function postJson(payload) {
                const response = await fetch('cm-api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                if (!response.ok || !data.ok) {
                    throw new Error(data.message || 'Request failed.');
                }
                return data;
            }

            // Inline row Save & Delete
            document.addEventListener('click', async (event) => {
                const row = event.target.closest('tr[data-row-id]');
                if (!row) return;

                const id = parseInt(row.dataset.rowId, 10);
                const section = row.dataset.section;

                const saveBtn = event.target.closest('.save-row-btn');
                if (saveBtn) {
                    const values = {};
                    row.querySelectorAll('.inline-field').forEach((input) => {
                        values[input.dataset.col] = input.value;
                    });

                    saveBtn.disabled = true;
                    try {
                        const data = await postJson({
                            action: 'update',
                            section,
                            id,
                            ...values
                        });
                        window.showEchoToast?.(data.message || `Saved row #${id}.`, 'success');
                    } catch (err) {
                        window.showEchoToast?.(err.message, 'danger');
                    } finally {
                        saveBtn.disabled = false;
                    }
                    return;
                }

                const delBtn = event.target.closest('.delete-row-btn');
                if (delBtn) {
                    if (!confirm(`Delete record #${id} from ${section}?`)) return;
                    delBtn.disabled = true;
                    try {
                        const data = await postJson({ action: 'delete', section, id });
                        row.remove();
                        window.showEchoToast?.(data.message || `Deleted row #${id}.`, 'success');
                    } catch (err) {
                        window.showEchoToast?.(err.message, 'danger');
                        delBtn.disabled = false;
                    }
                }
            });

            // Add / Remove dynamic columns inside the New Table modal
            const columnsBuilder = document.getElementById('columnsBuilder');
            const addColumnBtn = document.getElementById('addColumnBtn');

            addColumnBtn?.addEventListener('click', () => {
                const div = document.createElement('div');
                div.className = 'row g-2 column-row';
                div.innerHTML = `
                    <div class="col-6">
                        <input type="text" class="form-control form-control-sm col-name" placeholder="column_name" pattern="[a-z0-9_]+" required>
                    </div>
                    <div class="col-4">
                        <select class="form-select form-select-sm col-type">
                            <option value="VARCHAR(255)">Text (VARCHAR 255)</option>
                            <option value="TEXT">Long Text (TEXT)</option>
                            <option value="INT">Integer (INT)</option>
                            <option value="DECIMAL(10,2)">Price / Decimal (10,2)</option>
                        </select>
                    </div>
                    <div class="col-2 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-col-btn" aria-label="Remove column">&times;</button>
                    </div>
                `;
                columnsBuilder?.appendChild(div);
            });

            columnsBuilder?.addEventListener('click', (event) => {
                if (!event.target.closest('.remove-col-btn')) return;
                const rows = columnsBuilder.querySelectorAll('.column-row');
                if (rows.length > 1) {
                    event.target.closest('.column-row')?.remove();
                }
            });

            // Submit New Table modal form
            const createTableForm = document.getElementById('createTableForm');
            createTableForm?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const tableName = document.getElementById('newTableName')?.value.trim().toLowerCase();
                const cols = [];

                columnsBuilder?.querySelectorAll('.column-row').forEach((colRow) => {
                    const name = colRow.querySelector('.col-name')?.value.trim().toLowerCase();
                    const type = colRow.querySelector('.col-type')?.value;
                    if (name) {
                        cols.push({ name, type });
                    }
                });

                try {
                    const data = await postJson({
                        action: 'create_table',
                        table_name: tableName,
                        columns: cols
                    });
                    window.showEchoToast?.(data.message || `Created table ${tableName}.`, 'success');
                    setTimeout(() => {
                        window.location.href = `admin-cm.php?section=${encodeURIComponent(tableName)}`;
                    }, 600);
                } catch (err) {
                    window.showEchoToast?.(err.message, 'danger');
                }
            });
        });
    </script>
</body>
</html>
