<?php
session_start(); // Start the session

// Destroy the session (log out the user)
session_unset();
session_destroy();

// Redirect to login page
header("Location: ../../login.php");
exit();
?>
