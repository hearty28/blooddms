<?php
session_start();
require_once '../database/database.php';

// Ensure the user is logged in and is a hospital
if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'hospital') {
    header('Location: ../index.php');
    exit();
}

$hospital_id = $_SESSION['user_id'];

// Fetch incoming blood stock requests
$stmt = $pdo->prepare("
    SELECT 
        r.request_id,
        r.blood_stock_id,
        r.request_date,
        r.units_requested,
        r.status,
        h.Hospital_Name AS requesting_hospital,
        bs.blood_type
    FROM request_bloodstock r
    JOIN tb_hospital h ON r.hospital_id = h.hospital_id  -- requester
    JOIN tb_bloodstocks bs ON r.blood_stock_id = bs.blood_stock_id
    WHERE r.recipient_id = :hospital_id
    ORDER BY r.request_date DESC
");
$stmt->execute(['hospital_id' => $hospital_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Stock Requests</title>
    <link rel="stylesheet" href="../assets/css/hospital-dashboard.css">
</head>
<body>

<nav>
    <ul>
        <li><a href="hospital_dashboard.php">Dashboard</a></li>
        <li><a href="view_donations.php">View Donations</a></li>
        <li><a href="manage_stock.php">Manage Blood Stock</a></li>
        <li><a href="request_blood_form.php">Request Blood</a></li> <!-- NEW LINK -->
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="dashboard-container">
    <h1>Incoming Blood Stock Requests</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Requesting Hospital</th>
                    <th>Blood Type</th>
                    <th>Units Requested</th>
                    <th>Status</th>
                    <th>Request Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($requests)): ?>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?= htmlspecialchars($request['requesting_hospital']) ?></td>
                            <td><?= htmlspecialchars($request['blood_type']) ?></td>
                            <td><?= (int)$request['units_requested'] ?></td>
                            <td><?= htmlspecialchars($request['status']) ?></td>
                            <td><?= htmlspecialchars($request['request_date']) ?></td>
                            <td>
                                <?php if (strtolower(trim($request['status'])) === 'pending'): ?>
                                    <form method="post" action="functions/process_request.php" style="display:inline-block; align-content:center;">
                                        <input type="hidden" name="request_id" value="<?= (int)$request['request_id'] ?>">
                                        <button type="submit" name="action" value="accept" class="btn btn-accept">Accept</button>
                                    </form>
                                    <form method="post" action="functions/process_request.php" style="display:inline-block;">
                                        <input type="hidden" name="request_id" value="<?= (int)$request['request_id'] ?>">
                                        <button type="submit" name="action" value="reject" class="btn btn-reject">Reject</button>
                                    </form>
                                <?php else: ?>
                                    <span class="status-label"><?= htmlspecialchars($request['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No blood stock requests at this time.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
