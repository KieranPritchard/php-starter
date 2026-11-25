<?php 
    session_start();

    // Destroys and resets the session
    session_unset();

    session_destroy();

    // Redirects the user to the index.php page
    header("location: /pizzeria/index.php");
?>