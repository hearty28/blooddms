<?php
session_start();
require_once '../database/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'hospital') {
    header('Location: ../index.php');
    exit();
}

$hospital_id = $_SESSION['user_id'];

// Fetch total blood quantity (in ml) grouped by blood type
$stmt = $pdo->prepare("
    SELECT blood_type, SUM(quantity) AS total_ml
    FROM tb_bloodstocks
    WHERE hospital_id = :hospital_id
    GROUP BY blood_type
    ORDER BY blood_type ASC
");
$stmt->execute(['hospital_id' => $hospital_id]);
$stock_summary = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Blood Stock</title>
    <link rel="stylesheet" href="../assets/css/hospital-dashboard.css">
    <style>
        /* Optional: simple table styling */
        table {
            width: 50%;
            margin: 20px auto;
            border-collapse: collapse;
            text-align: center;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            color: black;
        }
        th {
            background-color: #f2f2f2;
        }
        h1 {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="hospital_dashboard.php">Dashboard</a></li>
        <li><a href="view_donations.php">View Donations</a></li>
        <li><a href="blood_stocks_request.php">Blood Stock Requests</a></li>
        <li><a href="request_blood_form.php">Request Blood</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="dashboard-container">
    <h1>Blood Stock Inventory</h1>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Blood Type</th>
                    <th>Total Bags Available</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($stock_summary): ?>
                    <?php foreach ($stock_summary as $entry): 
                        $bags = floor($entry['total_ml'] / 450); // Convert ml to bags
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($entry['blood_type']) ?></td>
                            <td><?= $bags ?> Bag<?= $bags != 1 ? 's' : '' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">No blood stock available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>