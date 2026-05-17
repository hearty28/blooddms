<?php
// donors/functions/fetch_hospitals.php

// Function to get all hospitals
function getHospitals($pdo) {
    $hospital_query = "SELECT * FROM tb_hospital";
    $hospital_stmt = $pdo->prepare($hospital_query);
    $hospital_stmt->execute();
    return $hospital_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
