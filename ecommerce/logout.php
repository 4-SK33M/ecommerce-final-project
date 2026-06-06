<?php
    session_start();
    
    unset($_SESSION['CustomerID']);
    unset($_SESSION['FirstName']);
    unset($_SESSION['LastName']);
    unset($_SESSION['Email']);
    unset($_SESSION['Phone']);

    session_destroy();
    header("Location: main.php");
    exit();
?>