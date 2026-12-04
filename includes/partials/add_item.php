<?php 
    // Brings in the needed functions
    require __DIR__ . "/db.php";
    require __DIR__ . "/content_schema.php";

    // Checks if the request send was posted
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Gets the tables
        $tables = cm_get_tables($db);

        // Extracts the active section
        $active_section = $_GET['section'] ?? ($tables[0] ?? '');
        if (!in_array($active_section, $tables, true)) {
            $active_section = $tables[0] ?? '';
        }

        // Extracts the fields and column names
        $fields = $active_section !== '' ? cm_get_table_columns($db, $active_section) : array();

        // Stores the columns and the items to be inserted
        $insert_items = [];
        $cols = [];

        // Loops over the fields found in the active section
        foreach ($fields as $field) {
            // Stores the key and value
            $key = $field['name'];

            // Stores the raw value
            $raw_value = trim((string) ($_POST[$key] ?? ''));

            // Store clean data
            $insert_items[$key] = $raw_value;
            $cols[] = $field["name"];
        }

        // Builds the sql query
        $stmt = $db->prepare("INSERT INTO" . $active_section . "(" . implode(",", $cols) . ")" . "VALUES" . "(" . implode(",", $insert_items) . ")");

        // Executes the statement and redirects
        $stmt->execute();

        header("location: /dorset-divers/cms.php");
        exit();
    }
?>