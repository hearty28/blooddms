<?php
session_start();

// Check if the user is logged in as admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ../index.php');
    exit();
}

// Database connection
$host = 'localhost';
$db   = 'blood_bank';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hospital_id = $_POST['hospital_id'] ?? '';
    $blood_type = $_POST['blood_type'] ?? '';
    $units = $_POST['units'] ?? '';

    if (empty($hospital_id) || empty($blood_type) || empty($units)) {
        $message = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO blood_requests (hospital_id, blood_type, units, request_date) VALUES (?, ?, ?, NOW())");
        if ($stmt->execute([$hospital_id, $blood_type, $units])) {
            $message = "Blood request sent to hospital successfully.";
        } else {
            $message = "Failed to request blood.";
        }
    }
}

// Fetch hospital list
$hospitals = $pdo->query("SELECT id, name FROM hospitals")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Request Blood</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
</head>
<body>

<nav>
    <ul>
        <li><a href="donation_requests.php">Donation Requests</a></li>
        <li><a href="blood_requests.php">Blood Requests</a></li>
        <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="dashboard-container">
    <h1>Request Blood from Hospital</h1>

    <?php if (!empty($message)) echo "<p style='color: green;'>$message</p>"; ?>

    <form method="POST" action="">
        <label for="hospital_id">Select Hospital:</label><br>
        <select name="hospital_id" required>
            <option value="">-- Select Hospital --</option>
            <?php foreach ($hospitals as $hospital): ?>
                <option value="<?= htmlspecialchars($hospital['id']) ?>">
                    <?= htmlspecialchars($hospital['name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="blood_type">Blood Type:</label><br>
        <select name="blood_type" required>
            <option value="">-- Select Blood Type --</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select><br><br>

        <label for="units">Units Needed:</label><br>
        <input type="number" name="units" min="1" required><br><br>

        <button type="submit">Submit Request</button>
    </form>
</div>

</body>
</html>
