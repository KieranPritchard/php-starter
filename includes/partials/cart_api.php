<?php 
    // Starts the session and applies the json content header
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    header('Content-Type: application/json; charset=utf-8');

    // Checks if the card is not already created
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = array();
    }

    // Brings in the database
    require __DIR__ . "/db.php";

    // Extracts the catelogue from the database
    $stmt = $db->prepare("SELECT * FROM products WHERE quantity > 0");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC); 

    // Keys the catalogue array by each product's integer ID
    $catalog = array();
    foreach ($rows as $row) {
        $catalog[(int) $row["id"]] = $row;
    }

    // Stores the raw input from the cart and decodes it into an associative array
    $raw_input = file_get_contents("php://input");
    $data = json_decode($raw_input, true);

    // Extracts the information from the request
    $action = $data["action"];
    $product_id = (int) $data['product_id'];
    $quantity = (int) $data['quantity'];

    // The following section handles the different actions that can be taken by this file

    // Handles the add action
    if ($action === "add") {
        // Checks if the item is in the catelogue
        if (!isset($catalog[$product_id])) {
            // Outputs the error
            $_SESSION['toast'] = array(
                'message' => 'Username/Password do not match',
                'variant' => 'danger' // 'success', 'danger', 'warning', 'dark'
            );

            // Closes the database connection
            $db = null;

            header("location: /dorset-divers/cart.php");
            exit();
        }

        // Adds the data to the basket
        $quantity_to_add = $quantity;
        $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity_to_add;
    }

    // Handles the update function
    elseif ($action === "update") {
        // Checks the quantity
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } elseif (isset($catalog[$product_id])) {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }

    // Handles removing and clearing of the basket
    elseif ($action === 'remove') {
        unset($_SESSION['cart'][$product_id]);
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = array();
    }

    // Initalises the variables for the total items
    $total_items = 0;
    $subtotal = 0.00;
    $line_total = 0.00;

    // Loops ovr each of the items in the basket
    foreach ($_SESSION['cart'] as $id => $qty) {
        // Checks if the item has a id
        if (isset($catalog[$id])) {
            // Updates the variables
            $item_line = $catalog[$id]['price'] * $qty;
            $total_items += $qty;
            $subtotal += $item_line;

            // Adds the item to the line total
            if ($id === $product_id) {
                $lineTotal = $item_line;
            }
        }
    }

    // Variables to handle the shipping
    $free_shipping_threshold = 50.00;
    $shipping = ($subtotal === 0.00 || $subtotal >= $free_shipping_threshold) ? 0.00 : 4.99;
    $total = $subtotal + $shipping;

    // Sends back a response
    echo json_encode(array(
        "success" => true,
        "productId" => $product_id,
        "productName" => isset($catalog[$product_id]) ? $catalog[$product_id]['name'] : "",
        "quantity" => $_SESSION['cart'][$product_id] ?? 0,
        "lineTotal" => number_format($line_total, 2),
        "totalItems" => $total_items,
        "subtotal" => number_format($subtotal, 2),
        "shipping" => number_format($shipping, 2),
        "total" => number_format($total, 2)
    ));
?>