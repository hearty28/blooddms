<?php
session_start();
require_once '../database/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'hospital') {
    header('Location: ../index.php');
    exit();
}

$hospital_id = $_SESSION['user_id'];

// ==============================
// GET OTHER HOSPITALS
// ==============================
$stmt = $pdo->prepare("
    SELECT hospital_id, Hospital_Name
    FROM tb_hospital
    WHERE hospital_id != :id
");

$stmt->execute([
    'id' => $hospital_id
]);

$hospitals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ==============================
// GET BLOOD STOCKS
// ==============================
$stockStmt = $pdo->prepare("
    SELECT blood_stock_id, hospital_id, blood_type, quantity
    FROM tb_bloodstocks
    WHERE hospital_id IN (
        SELECT hospital_id
        FROM tb_hospital
        WHERE hospital_id != :id
    )
    ORDER BY hospital_id, blood_type
");

$stockStmt->execute([
    'id' => $hospital_id
]);

$stockData = [];

while ($row = $stockStmt->fetch(PDO::FETCH_ASSOC)) {

    $stockData[$row['hospital_id']][$row['blood_type']][] = [
        'id' => $row['blood_stock_id'],
        'quantity' => $row['quantity']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Request Blood</title>

<link rel="stylesheet" href="../assets/css/hospital-dashboard.css">


</head>
<body>

<!-- NAVIGATION -->
<nav>
    <ul>
        <li><a href="hospital_dashboard.php">Dashboard</a></li>
        <li><a href="view_donations.php">View Donations</a></li>
        <li><a href="manage_stock.php">Manage Blood Stock</a></li>
        <li><a href="blood_stocks_request.php">Blood Stock Requests</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<!-- FORM CONTAINER -->
<div class="dashboard-container">

    <h1>Request Blood</h1>

    <form action="functions/submit_blood_request.php" method="POST">

        <!-- HOSPITAL -->
        <label for="recipient_id">
            Request From:
        </label>

        <select name="recipient_id"
                id="recipient_id"
                required>

            <option value="">
                -- Select Hospital --
            </option>

            <?php foreach ($hospitals as $h): ?>

                <option value="<?= $h['hospital_id'] ?>">
                    <?= htmlspecialchars($h['Hospital_Name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <!-- BLOOD TYPE -->
        <label for="blood_type">
            Blood Type:
        </label>

        <select name="blood_type"
                id="blood_type"
                required>

            <option value="">
                -- Select Blood Type --
            </option>

        </select>

        <!-- BLOOD BAGS -->
        <label for="blood_stock_id">
            Available Blood Bags:
        </label>

        <select name="blood_stock_id"
                id="blood_stock_id"
                required>

            <option value="">
                -- Select Blood Bags --
            </option>

        </select>

        <!-- BUTTON -->
        <button type="submit">
            Submit Request
        </button>

    </form>

</div>

<script>

// ==============================
// STOCK DATA FROM PHP
// ==============================
const stockData = <?= json_encode($stockData) ?>;

const recipientSelect =
document.getElementById('recipient_id');

const bloodTypeSelect =
document.getElementById('blood_type');

const quantitySelect =
document.getElementById('blood_stock_id');

// ==============================
// EVENT LISTENERS
// ==============================
recipientSelect.addEventListener(
    'change',
    updateBloodTypes
);

bloodTypeSelect.addEventListener(
    'change',
    updateQuantities
);

// ==============================
// UPDATE BLOOD TYPES
// ==============================
function updateBloodTypes() {

    bloodTypeSelect.innerHTML =
    '<option value="">-- Select Blood Type --</option>';

    quantitySelect.innerHTML =
    '<option value="">-- Select Blood Bags --</option>';

    const hospitalId =
    recipientSelect.value;

    if (
        hospitalId &&
        stockData[hospitalId]
    ) {

        const types =
        Object.keys(stockData[hospitalId]);

        types.forEach(type => {

            const opt =
            document.createElement('option');

            opt.value = type;
            opt.textContent = type;

            bloodTypeSelect.appendChild(opt);

        });
    }
}

// ==============================
// UPDATE BLOOD BAGS
// ==============================
function updateQuantities() {

    quantitySelect.innerHTML =
    '<option value="">-- Select Blood Bags --</option>';

    const hospitalId =
    recipientSelect.value;

    const bloodType =
    bloodTypeSelect.value;

    if (
        hospitalId &&
        bloodType &&
        stockData[hospitalId] &&
        stockData[hospitalId][bloodType]
    ) {

        const entries =
        stockData[hospitalId][bloodType];

        entries.forEach(entry => {

            const opt =
            document.createElement('option');

            opt.value = entry.id;

            // DISPLAY AS BAGS
            opt.textContent =
            `${entry.quantity} bag(s)`;

            quantitySelect.appendChild(opt);

        });

    } else {

        const opt =
        document.createElement('option');

        opt.disabled = true;

        opt.textContent =
        'No blood bags available';

        quantitySelect.appendChild(opt);
    }
}

</script>

</body>
</html>