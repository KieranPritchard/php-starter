<?php
    // Start session so $_SESSION['toast'] and auth state work across requests
    session_start();

    // Return JSON from this API endpoint
    header('Content-Type: application/json; charset=utf-8');

    require __DIR__ . '/db.php';
    require __DIR__ . '/content_schema.php';

    // Store a flash toast message in the session for the next rendered page.
    function set_toast($message, $variant = 'success') {
        // Sets the toast
        $_SESSION['toast'] = [
            'message' => $message,
            'variant' => $variant,
        ];
    }

    // Send a structured JSON response and terminate execution.
    function respond_json($ok, $message, $variant, $statusCode = 200, $extra = []) {
        http_response_code($statusCode);
        echo json_encode(array_merge([
            'ok' => $ok,
            'message' => $message,
            'variant' => $variant,
        ], $extra));
        exit;
    }

    // Checks if the correct request was send
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Stores the raw body of the request and inputs
        $raw_body = file_get_contents('php://input');
        $input = [];

        // Checks if the request actually has contents
        if ($raw_body !== false && trim($raw_body) !== '') {
            // Decodes the request
            $decoded = json_decode($raw_body, true);
            if (!is_array($decoded)) {
                $db = null;
                respond_json(false, 'Invalid JSON payload.', 'danger', 400);
            }

            // Stores the decoded request
            $input = $decoded;
        } elseif (!empty($_POST)) {
            $input = $_POST;
        } else {
            $db = null;
            respond_json(false, 'Empty request body.', 'danger', 400);
        }

        // Stores the action and gets the allowed tables
        $action = $input['action'] ?? '';
        $allowed_tables = cm_get_tables($db);

        // Starts an error handling block
        try {
            switch ($action) {
                // Handles the update section
                case 'update': {
                    // Stores the section
                    $section = $input['section'];

                    // Stores the id
                    $id = $input['id'];

                    // Checks if teh session is valid
                    if ($section === '' || !in_array($section, $allowed_tables, true)) {
                        $db = null;
                        respond_json(false, 'Invalid or unknown table section.', 'danger', 400);
                    }
                    if ($id === false || $id === null) {
                        $db = null;
                        respond_json(false, 'Invalid record ID.', 'danger', 400);
                    }

                    // Gets the data about the tabl
                    $columns_meta = cm_get_table_columns($db, $section);
                    $allowed_cols = array_keys($columns_meta);
                    $reserved_keys = ['action', 'section', 'id'];

                    $set_clauses = [];
                    $params = [':id' => $id];

                    // Loops over each key and value
                    foreach ($input as $key => $value) {
                        // Checks if the key is allowed
                        if (in_array($key, $reserved_keys, true) || !in_array($key, $allowed_cols, true)) {
                            continue;
                        }

                        // Stores the field type
                        $field_type = $columns_meta[$key]['type'];
                        if ($value === '' && in_array($field_type, ['number', 'integer'], true)) {
                            $val = null;
                        }

                        // Formats everything for next couple of actions
                        $placeholder = ':col_' . $key;
                        $set_clauses[] = "`{$key}` = {$placeholder}";
                        $params[$placeholder] = $value;
                    }

                    // Checks if set clauses is empty
                    if (empty($set_clauses)) {
                        $db = null;
                        respond_json(false, 'No valid fields provided to update.', 'warning', 400);
                    }

                    // Creates the update query
                    $sql = "UPDATE `{$section}` SET " . implode(', ', $set_clauses) . " WHERE `id` = :id";
                    $stmt = $db->prepare($sql);
                    $stmt->execute($params);

                    $db = null;
                    respond_json(true, "Saved row #{$id} in {$section}.", 'success', 200);
                }

                // Handles deleting of sections
                case 'delete': {
                    // Gets the section
                    $section = $input['section'];

                    // Stores the row id
                    $id = $input['id'];

                    // Checks if the section is filled in
                    if ($section === '' || !in_array($section, $allowed_tables, true)) {
                        $db = null;
                        respond_json(false, 'Invalid or unknown table section.', 'danger', 400);
                    }
                    if ($id === false || $id === null) {
                        $db = null;
                        respond_json(false, 'Invalid record ID.', 'danger', 400);
                    }

                    // Deletes the row
                    $stmt = $db->prepare("DELETE FROM `{$section}` WHERE `id` = :id");
                    $stmt->execute([':id' => $id]);

                    if ($stmt->rowCount() === 0) {
                        $db = null;
                        respond_json(false, "Row #{$id} was not found.", 'warning', 404);
                    }

                    $db = null;
                    respond_json(true, "Deleted row #{$id} from {$section}.", 'success', 200);
                }

                default:
                    $db = null;
                    respond_json(false, 'Unsupported or missing action.', 'danger', 400);
            }
        } catch (Throwable $e) {
            $db = null;
            error_log('cm-api.php error: ' . $e->getMessage());
            respond_json(false, 'Server error while processing request.', 'danger', 500);
        }
    } else {
        $db = null;
        respond_json(false, 'Method not allowed.', 'danger', 405);
    }
?>