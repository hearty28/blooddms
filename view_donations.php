<?php
session_start();

// Ensure only hospitals access this page
if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'hospital') {
    header('Location: ../index.php');
    exit();
}

include('../database/database.php');

$hospital_id = $_SESSION['user_id'];

// ==============================
// HANDLE ACTIONS
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $donation_id = $_POST['donation_id'];
    $action = $_POST['action'];

    // Fetch donation
    $stmt = $pdo->prepare("
        SELECT * FROM tb_donations
        WHERE donation_id = :donation_id
        AND hospital_id = :hospital_id
    ");

    $stmt->execute([
        ':donation_id' => $donation_id,
        ':hospital_id' => $hospital_id
    ]);

    $donation = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($donation) {

        // ==============================
        // ACCEPT FOR TESTING
        // ==============================
        if ($action === 'testing') {

            $update = $pdo->prepare("
                UPDATE tb_donations
                SET status = 'Testing'
                WHERE donation_id = :donation_id
            ");

            $update->execute([
                ':donation_id' => $donation_id
            ]);
        }

        // ==============================
        // FIT FOR DONATION
        // ==============================
        elseif ($action === 'fit') {

            // Update status
            $update = $pdo->prepare("
                UPDATE tb_donations
                SET status = 'Accepted'
                WHERE donation_id = :donation_id
            ");

            $update->execute([
                ':donation_id' => $donation_id
            ]);

            // Insert to blood stocks
            $insert = $pdo->prepare("
                INSERT INTO tb_bloodstocks
                (donation_id, blood_type, quantity, hospital_id)
                VALUES
                (:donation_id, :blood_type, :quantity, :hospital_id)
            ");

            $insert->execute([
                ':donation_id' => $donation_id,
                ':blood_type' => $donation['blood_type'],
                ':quantity' => $donation['quantity'],
                ':hospital_id' => $hospital_id
            ]);
        }

        // ==============================
        // REJECT DONATION
        // ==============================
        elseif ($action === 'reject') {

            $update = $pdo->prepare("
                UPDATE tb_donations
                SET status = 'Rejected'
                WHERE donation_id = :donation_id
            ");

            $update->execute([
                ':donation_id' => $donation_id
            ]);
        }
    }

    header("Location: view_donations.php");
    exit();
}

// ==============================
// FETCH DONATIONS
// ==============================
$stmt = $pdo->prepare("
    SELECT * FROM tb_donations
    WHERE hospital_id = :hospital_id
    ORDER BY donation_date DESC
");

$stmt->execute([
    ':hospital_id' => $hospital_id
]);

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Donations</title>

<link rel="stylesheet" href="../assets/css/hospital-dashboard.css">

</head>
<body>

<!-- NAVIGATION -->
<nav>
    <ul>
        <li><a href="hospital_dashboard.php">Dashboard</a></li>
        <li><a href="manage_stock.php">Manage Blood Stock</a></li>
        <li><a href="blood_stocks_request.php">Blood Stock Requests</a></li>
        <li><a href="request_blood_form.php">Request Blood</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<!-- HEADER -->
<div class="dashboard-container">
    <h1>Donation Records</h1>
    <p>Check donor blood first before accepting donation.</p>
</div>

<!-- TABLE -->
<div class="table-container">

<table>

<thead>
<tr>
    <th>Donor Name</th>
    <th>Date</th>
    <th>Blood Type</th>
    <th>Quantity (ml)</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if(count($donations) > 0): ?>

<?php foreach($donations as $donation): ?>

<tr>

<td><?= htmlspecialchars($donation['donor_name']) ?></td>

<td><?= htmlspecialchars($donation['donation_date']) ?></td>

<td><?= htmlspecialchars($donation['blood_type']) ?></td>

<td><?= htmlspecialchars($donation['quantity']) ?></td>

<td class="status 
<?=
    strtolower($donation['status'])
?>">
    <?= htmlspecialchars($donation['status']) ?>
</td>

<td class="action-buttons">

<?php if($donation['status'] === 'Pending'): ?>

    <!-- ACCEPT FOR TESTING -->
    <form method="POST">
        <input type="hidden" name="donation_id"
        value="<?= $donation['donation_id'] ?>">

        <input type="hidden" name="action" value="testing">

        <button type="submit" class="testing-btn">
            Accept for Testing
        </button>
    </form>

    <!-- REJECT -->
    <form method="POST">
        <input type="hidden" name="donation_id"
        value="<?= $donation['donation_id'] ?>">

        <input type="hidden" name="action" value="reject">

        <button type="submit" class="reject-btn">
            Reject
        </button>
    </form>

<?php elseif($donation['status'] === 'Testing'): ?>

    <!-- FIT FOR DONATION -->
    <form method="POST">
        <input type="hidden" name="donation_id"
        value="<?= $donation['donation_id'] ?>">

        <input type="hidden" name="action" value="fit">

        <button type="submit" class="accept-btn">
            Fit for Donation
        </button>
    </form>

    <!-- REJECT -->
    <form method="POST">
        <input type="hidden" name="donation_id"
        value="<?= $donation['donation_id'] ?>">

        <input type="hidden" name="action" value="reject">

        <button type="submit" class="reject-btn">
            Reject
        </button>
    </form>

<?php else: ?>

    -

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
    <td colspan="6">No donation records found.</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</body>
</html>