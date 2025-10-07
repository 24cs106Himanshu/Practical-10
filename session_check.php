<?php
session_start();

// Redirect if user not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Timeout after 5 minutes (300 seconds)
$timeout_duration = 300;

if (isset($_SESSION['last_activity']) && 
   (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?message=Session+Timed+Out");
    exit();
}

// Update last activity time
$_SESSION['last_activity'] = time();
?>
