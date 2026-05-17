<?php
session_start();

// Check if the user is logged in as admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['login_type']) || $_SESSION['login_type'] !== 'admin') {
    // If not an admin, redirect to the login page
    // echo('theres is a bug');
    header('Location: ../index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css"> <!-- Correct path to your CSS file -->
    <title>Admin Dashboard</title>
</head>
<body>

    <nav>
        <ul>
            <li><a href="registered_donors.php">View Registered Donors</a></li>
            <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <h1>Welcome Admin!</h1>
        <p>Admin Dashboard</p>
    </div>

</body>
</html>
