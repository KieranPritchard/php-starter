<?php 
    // Brings in the needed files
    require __DIR__ . "/db.php";

    // Starts a new session
    session_start();

    // Checks if a post request was send
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Stores the data 
        $email = htmlspecialchars(trim($_POST["email"]));
        $password = htmlspecialchars(trim($_POST["password"]));

        // Prepares the statement
        $stmt = $db->prepare("SELECT * FROM users WHERE email=?");

        // Executes the statement 
        $stmt->execute([$email]);

        // Gets the result
        $user = $stmt->fetch();

        // Checks if the user exists and if the password is correct
        if ($user && password_verify($password, $user["password"])) {
            // Sets the session data
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["email"];
            $_SESSION["loggedin"] = true;

            header("location: /pizzeria/index.php");
            exit;
        } else {
            // Outputs the error
            echo "The username and/or password do not match";

            // Closes the conn
            $db = null;

            exit();
        }
    }
?>