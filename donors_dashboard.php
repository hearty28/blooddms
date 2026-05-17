<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

include('../database/database.php');

$user_id = $_SESSION['user_id'];

// Fetch donor info
$query = "SELECT * FROM tb_donors WHERE donor_id = :user_id LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch();

if (!$user) {
    header('Location: ../index.php');
    exit();
}

// Fetch donation history (includes the most recent donation automatically)
$historyQuery = "SELECT d.*, h.Hospital_Name 
                 FROM tb_donations d
                 LEFT JOIN tb_hospital h ON d.hospital_id = h.hospital_id
                 WHERE d.donor_id = :user_id
                 ORDER BY d.donation_date DESC";
$historyStmt = $pdo->prepare($historyQuery);
$historyStmt->bindParam(':user_id', $user_id);
$historyStmt->execute();
$donations = $historyStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/user-dashboard.css">
</head>
<body>
    <nav class="navbar">
    <ul>
        <li><a href="donate.php">Donate</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="dashboard-container">
    <h2>Welcome, <?php echo htmlspecialchars($user['Name']); ?>!</h2>

    <h3>Your Donation History</h3>
    <?php if (count($donations) > 0): ?>
        <table class="donation-history">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Quantity (bags)</th>
                    <th>Blood Type</th>
                    <th>Hospital</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donations as $index => $donation): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo date("F j, Y", strtotime($donation['donation_date'])); ?></td>
                        <td><?php echo htmlspecialchars($donation['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($donation['blood_type']); ?></td>
                        <td><?php echo htmlspecialchars($donation['Hospital_Name']); ?></td>
                        <td><?php echo htmlspecialchars($donation['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You haven’t made any donations yet. Go <a href="donate.php">donate now</a>!</p>
    <?php endif; ?>
</div>
</body>
</html>