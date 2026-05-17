<?php
session_start(); // Start the session to access session variables

// Check if the user is logged in as admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['login_type']) || $_SESSION['login_type'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// Include the database connection
include('../database/database.php');

// Handle hospital deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_hospital'])) {

    $hospital_id = $_POST['delete_hospital'];

    if (is_numeric($hospital_id)) {

        try {

            $pdo->beginTransaction();

            // Get donation IDs related to this hospital
            $donationQuery = "
                SELECT donation_id 
                FROM tb_donations 
                WHERE hospital_id = :hospital_id
            ";

            $stmt = $pdo->prepare($donationQuery);
            $stmt->execute(['hospital_id' => $hospital_id]);

            $donations = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // Delete bloodstocks first
            if (!empty($donations)) {

                $placeholders = implode(',', array_fill(0, count($donations), '?'));

                $deleteBloodstocks = "
                    DELETE FROM tb_bloodstocks 
                    WHERE donation_id IN ($placeholders)
                ";

                $stmt = $pdo->prepare($deleteBloodstocks);
                $stmt->execute($donations);

                // Delete donations
                $deleteDonations = "
                    DELETE FROM tb_donations 
                    WHERE donation_id IN ($placeholders)
                ";

                $stmt = $pdo->prepare($deleteDonations);
                $stmt->execute($donations);
            }

            // Finally delete hospital
            $deleteHospital = "
                DELETE FROM tb_hospital 
                WHERE hospital_id = :hospital_id
            ";

            $stmt = $pdo->prepare($deleteHospital);
            $stmt->execute(['hospital_id' => $hospital_id]);

            $pdo->commit();

            header("Location: " . $_SERVER['PHP_SELF']);
            exit();

        } catch (PDOException $e) {

            $pdo->rollBack();

            die("Delete failed: " . $e->getMessage());
        }
    }
}

// Fetch all hospitals
$query = "SELECT * FROM tb_hospital";
$stmt = $pdo->prepare($query);
$stmt->execute();
$hospitals = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hospitals</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
</head>
<body>
    <nav>
        <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="registered_donors.php">View Registered Donors</a></li>
        <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <h1>Manage Hospitals</h1>

        <!-- Form to add a new hospital -->
        <form method="POST" style="margin-bottom: 20px;" class="manage-hospital-form">
            <label for="hospital_name">Hospital Name:</label>
            <input type="text" id="hospital_name" name="hospital_name" required>

            <label for="hospital_email">Hospital Email:</label>
            <input type="email" id="hospital_email" name="hospital_email" required>

            <label for="hospital_password">Hospital Password:</label>
            <input type="text" id="hospital_password" name="hospital_password" required>

            <button type="submit">Add Hospital</button>
        </form>

        <!-- Hospital list table -->
        <table>
            <thead>
                <tr>
                    <th>Hospital ID</th>
                    <th>Hospital Name</th>
                    <th>Hospital Email</th>
                    <th>Hospital Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hospitals as $hospital): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($hospital['hospital_id']); ?></td>
                        <td><?php echo htmlspecialchars($hospital['Hospital_Name']); ?></td>
                        <td><?php echo htmlspecialchars($hospital['Hospital_Email']); ?></td>
                        <td><?php echo htmlspecialchars($hospital['Hospital_Password']); ?></td>
                        <td>
                            <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this hospital?');">
                                <input type="hidden" name="delete_hospital" value="<?php echo htmlspecialchars($hospital['hospital_id']); ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
