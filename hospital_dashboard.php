<?php
session_start();

// Check if the user is logged in as a hospital
if (!isset($_SESSION['user_id']) || !isset($_SESSION['login_type']) || $_SESSION['login_type'] !== 'hospital') {
    header('Location: ../index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hospital Dashboard</title>
    <link rel="stylesheet" href="../assets/css/hospital-dashboard.css" />
</head>
<body>

<nav>
    <ul>
        <li><a href="view_donations.php">View Donations</a></li>
        <li><a href="manage_stock.php">Manage Blood Stock</a></li>
        <li><a href="blood_stocks_request.php">Blood Stock Requests</a></li>
        <li><a href="request_blood_form.php">Request Blood</a></li> <!-- NEW LINK -->
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="dashboard-container">
    <h1>Welcome Hospital!</h1>
    <p>This is your dashboard where you can manage donations and blood stock.</p>
</div>

</body>
</html>
