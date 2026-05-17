<?php
// donors/functions/handle_donation_submission.php

// Include the file that contains the donateBlood function
include('donate_blood.php');

// Function to handle donation submission
function handleDonationSubmission($pdo, $user, $user_id) {
    // Check if form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Retrieve form data
        $blood_type = $_POST['blood_type'];
        $quantity = $_POST['quantity'];
        $hospital_id = $_POST['hospital_id'];

        // Ensure no required field is empty
        if (empty($blood_type) || empty($quantity) || empty($hospital_id)) {
            return "Please fill all the fields.";
        }

        // Call the donateBlood function to insert the donation
        $donor_name = $user['Name']; // Donor name from the logged-in user's data
        $message = donateBlood($pdo, $user_id, $donor_name, $blood_type, $quantity, $hospital_id);

        // Return the success or error message from the donateBlood function
        return $message;
    }
}
?>
