<?php
// donors/donate.php

session_start(); 


if (!isset($_SESSION['user_id'])) {
   
    header('Location: ../index.php');
    exit();  
}

// Include the database connection
include('../database/database.php');

include('functions/fetch_user_info.php');
include('functions/fetch_hospitals.php');
include('functions/handle_donation_submission.php');

// Get the user ID from session
$user_id = $_SESSION['user_id'];

// Fetch user information from the database
$user = getUserInfo($pdo, $user_id);


if (!$user) {
    header('Location: ../index.php');
    exit();
}

// Fetch all hospitals to populate the dropdown
$hospitals = getHospitals($pdo);

// Handle the donation submission
$message = handleDonationSubmission($pdo, $user, $user_id);

// Determine success or error message
if ($message === "Thank you for your donation!") {
    $success_message = $message;
} else {
    $error_message = $message;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - Donate</title>
    <link rel="stylesheet" href="../assets/css/donate.css">  <!-- Include your CSS file -->
</head>
<body>

    <div class="donate-container">
        <h2>Welcome, <?php echo htmlspecialchars($user['Name']); ?>!</h2>
        

        <?php if (isset($error_message)): ?>
            <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <p class="success-message"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>

        <h3>Make a Donation</h3>

        <form action="donate.php" method="POST" class="donation-form">

            <div class="input-field">
                <label for="donor_name">Donor Name</label>
                <input type="text" id="donor_name" name="donor_name" value="<?php echo htmlspecialchars($user['Name']); ?>" readonly>
            </div>


            <div class="input-field">
                <label for="blood_type">Blood Type</label>
                <input type="text" id="blood_type" name="blood_type" value="<?php echo htmlspecialchars($user['Blood_Group']); ?>" readonly>
            </div>

           <div class="input-field">
    <label for="quantity">Quantity (bags)</label>

    <input 
        type="number"
        id="quantity"
        name="quantity"
        value="1"
        readonly
    >

</div>

            <div class="input-field">
                <label for="hospital_id">Hospital Name</label>
                <select id="hospital_id" name="hospital_id" required>
                    <option value="">Select Hospital</option>
                    <?php foreach ($hospitals as $hospital): ?>
                        <option value="<?php echo $hospital['hospital_id']; ?>"><?php echo htmlspecialchars($hospital['Hospital_Name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="donate-btn">Donate</button>
        </form>

        <nav class="nav-links">
            <ul>
                <li><a href="donors_dashboard.php">Dashboard</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

</body>
</html>
