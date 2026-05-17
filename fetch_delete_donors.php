<?php
function fetchAllDonors($pdo) {
    $query = "SELECT Name, Email, Password, Phone, Address, Blood_Group, Date_Of_Birth, donor_id FROM tb_donors";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll();
}

function deleteDonor($pdo, $donor_id) {
    $delete_query = "DELETE FROM tb_donors WHERE donor_id = :donor_id";
    $stmt = $pdo->prepare($delete_query);
    $stmt->bindParam(':donor_id', $donor_id, PDO::PARAM_INT);
    return $stmt->execute();
}
