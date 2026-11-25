<?php 
    // Brings in the needed files
    require __DIR__ . "/db.php";

    // Checks if the request send was a post request
    if ($_SERVER["REQUEST_METHOD"]) {
        // Stores the variables from the request
        $full_name = htmlspecialchars(trim($_POST["full_name"]));
        $email = htmlspecialchars(trim($_POST["email"]));
        $password = htmlspecialchars(trim($_POST["password"]));
        $confirm_password = htmlspecialchars(trim($_POST["password_confirm"]));

        // Prepares the query and executes a query to find if the user already exists
        $check_user_stmt = $db->prepare("SELECT * FROM users WHERE email=?");
        $check_user_stmt->execute([$email]);

        // Checks for if there is more than one user
        if($check_user_stmt->rowCount() > 0){
            // Outputs the error
            echo "User already exists";

            $db = null;

            exit();
        }

        // Checks if the passwords match
        if ($password !== $confirm_password) {
            // Outputs the error
            echo "Passwords do not match";

            // Closes the conn
            $db = null;

            exit();
        }

        // Prepares a database query
        $add_user_stmt = $db->prepare("INSERT INTO users (full_name, email, password, role_id) VALUES (?, ?, ?, '1')");

        // Creates the password hash
        $password_hash = password_hash($confirm_password, PASSWORD_DEFAULT);

        // Adds the user to the database
        $add_user_stmt->execute([$full_name, $password_hash, $password_hash]);

        // Closes the conn
        $db = null;

        // Redirects the user to the home page
        header("location: /pizzeria/index.php");
        exit;
    }
?>