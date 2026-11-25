<?php 
    // Database Credentials
    $servername = "localhost";
    $username = "";
    $password = "";
    $database = "";

    try {
        // Creates a new database conenction
        $db = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        // set the PDO error mode to exception
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
?>