<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

include('../database/database.php');
include('functions/fetch_delete_donors.php');

// Fetch donors
$donors = fetchAllDonors($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Donors</title>
    <link rel="stylesheet" href="../assets/css/registered_donors.css">
</head>
<body>

<nav>
    <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="dashboard-container" wide>
    <h1>Registered Donors</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Donor ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Blood Group</th>
                    <th>Date of Birth</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donors as $donor): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($donor['donor_id']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Name']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Email']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Password']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Phone']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Address']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Blood_Group']); ?></td>
                        <td><?php echo htmlspecialchars($donor['Date_Of_Birth']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
