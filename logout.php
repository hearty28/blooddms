<?php
// logout.php

// Start the session and destroy it to log the user out
session_start();
session_destroy();

// Redirect the user to the login page
header('Location: index.php'); // Redirect to login page
exit();
?>
