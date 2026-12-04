<?php 
    // This constant stores the hidden columns that shouldnt be shown
    const CM_HIDDEN_COLUMNS = array('id', 'password', 'created_at', 'updated_at');

    // Stores the overides for if there are labels that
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

    // Function to get the tables
    function cm_get_tables($pdo) {
        // Extracts akk if the tables and columns
        $stmt = $pdo->query("SHOW TABLES");
        $all_tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        return $all_tables;
    }

    // Gets the table columns
    function cm_get_table_columns($pdo, $table) {
        // Extracts the columns for the table
        $stmt = $pdo->prepare("SHOW TABLES LIKE :table");
        $stmt->execute(array(':table' => $table));
        if (!$stmt->fetchColumn()) {
            return array();
        }

        // Extracts the structure of the table
        $stmt = $pdo->query("DESCRIBE `{$table}`");
        $raw_cols = $stmt->fetchAll();

        // Stores the fields when they are processed
        $fields = array();

        // Loops over the raw columns
        foreach ($raw_cols as $col) {
            // Stores the column name and checks if it is in the blacklist
            $colName = $col['Field'];
            if (in_array($colName, CM_HIDDEN_COLUMNS, true)) {
                continue;
            }

            // Stores the column
            $sqlType = strtolower((string) $col['Type']);
            $inputType = 'text';
            $step = null;

            // Sets the input type for the form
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

            // Creates the label overid
            $label = CM_LABEL_OVERRIDES[$colName] ?? ucwords(str_replace('_', ' ', $colName));
            $isRequired = ($col['Null'] === 'NO' && $col['Default'] === null && $colName !== 'status');

            // Returns the field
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
?>