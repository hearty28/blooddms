<?php
// donors/functions/donate_blood.php

// Function to handle donation insertion into the database
function donateBlood($pdo, $user_id, $donor_name, $blood_type, $quantity, $hospital_id) {
    $donation_date = date('Y-m-d H:i:s');
    $status = 'Pending';

    $query = "INSERT INTO tb_donations 
        (donor_id, donor_name, donation_date, blood_type, quantity, hospital_id, status) 
        VALUES 
        (:donor_id, :donor_name, :donation_date, :blood_type, :quantity, :hospital_id, :status)";
    
    $stmt = $pdo->prepare($query);

    $stmt->bindParam(':donor_id', $user_id);
    $stmt->bindParam(':donor_name', $donor_name);
    $stmt->bindParam(':donation_date', $donation_date);
    $stmt->bindParam(':blood_type', $blood_type);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':hospital_id', $hospital_id);
    $stmt->bindParam(':status', $status);

    if ($stmt->execute()) {
        return "Thank you for your donation!";
    } else {
        return "Something went wrong. Please try again.";
    }
}
?>
