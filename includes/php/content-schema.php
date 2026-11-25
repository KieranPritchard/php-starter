<?php
const CM_HIDDEN_COLUMNS = array('id', 'created_at', 'updated_at');

const CM_LABEL_OVERRIDES = array(
    'name'          => 'Title / Name',
    'reviewer_name' => 'Reviewer Name',
    'product_name'  => 'Product Reviewed',
    'compare_at'    => 'Compare-at Price (£)',
    'price'         => 'Price (£)',
    'item_count'    => 'Product Count',
    'image'         => 'Image URL',
    'quote'         => 'Review Quote',
);

function cm_get_tables(PDO $pdo, array $allowlist = array()): array
{
    $stmt = $pdo->query("SHOW TABLES");
    $allTables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($allowlist)) {
        return $allTables;
    }

    $tables = array();
    foreach ($allowlist as $table) {
        if (in_array($table, $allTables, true)) {
            $tables[] = $table;
        }
    }
    return $tables;
}

function cm_get_table_columns(PDO $pdo, string $table): array
{
    $stmt = $pdo->prepare("SHOW TABLES LIKE :table");
    $stmt->execute(array(':table' => $table));
    if (!$stmt->fetchColumn()) {
        return array();
    }

    $stmt = $pdo->query("DESCRIBE `{$table}`");
    $rawCols = $stmt->fetchAll();

    $fields = array();
    foreach ($rawCols as $col) {
        $colName = $col['Field'];
        if (in_array($colName, CM_HIDDEN_COLUMNS, true)) {
            continue;
        }

        $sqlType = strtolower((string) $col['Type']);
        $inputType = 'text';
        $step = null;

        if (str_contains($sqlType, 'decimal') || str_contains($sqlType, 'float') || str_contains($sqlType, 'double')) {
            $inputType = 'number';
            $step = '0.01';
        } elseif (str_contains($sqlType, 'int') || str_contains($sqlType, 'bigint') || str_contains($sqlType, 'smallint')) {
            $inputType = 'number';
            $step = '1';
        } elseif ($colName === 'status' && str_contains($sqlType, 'enum')) {
            $inputType = 'select';
        } elseif (str_contains($sqlType, 'text') || str_contains($sqlType, 'mediumtext') || str_contains($sqlType, 'longtext')) {
            $inputType = 'text'; // compact input inside table cells
        } elseif (str_contains($colName, 'email')) {
            $inputType = 'email';
        } elseif (str_contains($colName, 'url') || $colName === 'image') {
            $inputType = 'url';
        }

        $label = CM_LABEL_OVERRIDES[$colName] ?? ucwords(str_replace('_', ' ', $colName));
        $isRequired = ($col['Null'] === 'NO' && $col['Default'] === null && $colName !== 'status');

        $fields[$colName] = array(
            'name'     => $colName,
            'label'    => $label,
            'type'     => $inputType,
            'step'     => $step,
            'required' => $isRequired,
            'sql_type' => $sqlType,
        );
    }

    return $fields;
}
