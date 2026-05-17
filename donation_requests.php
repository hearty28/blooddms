<?php
session_start(); // Start the session to access session variables

// Check if the user is logged in as admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['login_type']) || $_SESSION['login_type'] !== 'admin') {
    // If not an admin, redirect to the login page
    // echo('theres is a bug');
    header('Location: ../index.php');
    exit();
}

// Include the database connection
include('../database/database.php');

// Fetch pending donations from tb_donations
$query = "SELECT * FROM tb_donations WHERE status = 'pending'";
$stmt = $pdo->prepare($query);
$stmt->execute();
$pending_donations = $stmt->fetchAll();

// Insert donation into donation_request table if it's pending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept_donation_id'])) {
    $donation_id = $_POST['accept_donation_id'];
    
    // Insert donation request
    $insert_query = "INSERT INTO tb_requests (donation_id) VALUES (:donation_id)";
    $insert_stmt = $pdo->prepare($insert_query);
    $insert_stmt->bindParam(':donation_id', $donation_id);
    $insert_stmt->execute();

    // Optionally, update the status of the donation to reflect it's been accepted or processed
    $update_query = "UPDATE tb_donations SET status = 'accepted' WHERE donation_id = :donation_id";
    $update_stmt = $pdo->prepare($update_query);
    $update_stmt->bindParam(':donation_id', $donation_id); 
    $update_stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Requests</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li> <!-- Link to go back to the Dashboard -->
            <li><a href="donation_requests.php">Donation Requests</a></li>
            <li><a href="blood_requests.php">Blood Requests</a></li>
            <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <h1>Donation Requests</h1>

        <table>
            <thead>
                <tr>
                    <th>Donor Name</th>
                    <th>Donor Date</th>
                    <th>Blood Type</th>
                    <th>Quantity (ml)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending_donations as $donation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($donation['donor_name']); ?></td> <!-- Donor name is directly in tb_donations -->
                        <td><?php echo htmlspecialchars($donation['donation_date']); ?></td>
                        <td><?php echo htmlspecialchars($donation['blood_type']); ?></td>
                        <td><?php echo htmlspecialchars($donation['quantity']); ?></td> <!-- Use quantity here instead of quantity_ml -->
                        <td><?php echo htmlspecialchars($donation['status']); ?></td>
                        <td>
                            <form action="" method="POST">
                                <input type="hidden" name="accept_donation_id" value="<?php echo htmlspecialchars($donation['donation_id']); ?>">
                                <button type="submit">Accept</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
