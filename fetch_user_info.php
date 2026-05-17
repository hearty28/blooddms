<?php
// donors/functions/fetch_user_info.php

// Function to get the donor's details based on user_id
function getUserInfo($pdo, $user_id) {
    $query = "SELECT * FROM tb_donors WHERE donor_id = :user_id LIMIT 1"; 
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    return $stmt->fetch();
}
?>
