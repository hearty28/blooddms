<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../index.php');
    exit();
}

include('../database/database.php');

// Corrected JOIN: assuming donations table references request_id
$query = "
    SELECT 
        r.request_id,
        d.donor_name,
        d.blood_type,
        d.quantity,
        d.donation_date,
        d.status,
        h.hospital_name
    FROM tb_requests r
    LEFT JOIN tb_donations d ON d.request_id = r.request_id
    LEFT JOIN tb_hospital h ON d.hospital_id = h.hospital_id
";
$stmt = $pdo->prepare($query);
$stmt->execute();
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Requests</title>
    <link rel="stylesheet" href="../assets/css/blood_requests.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="donation_requests.php">Donation Requests</a></li>
            <li><a href="blood_requests.php">Blood Requests</a></li>
            <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="donate-container">
        <h2>Blood Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Donor Name</th>
                    <th>Blood Type</th>
                    <th>Quantity (ml)</th>
                    <th>Donation Date</th>
                    <th>Status</th>
                    <th>Hospital</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?= htmlspecialchars($request['request_id']) ?></td>
                        <td><?= htmlspecialchars($request['donor_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($request['blood_type'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($request['quantity'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($request['donation_date'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($request['status'] ?? 'Pending') ?></td>
                        <td><?= htmlspecialchars($request['hospital_name'] ?? 'N/A') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
