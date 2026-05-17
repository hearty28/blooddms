<?php
session_start();
require_once '../../database/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'hospital') {
    header('Location: ../index.php');
    exit();
}

$hospital_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_id = $_POST['recipient_id'] ?? null;
    $blood_type = $_POST['blood_type'] ?? null;
    $blood_stock_id = $_POST['blood_stock_id'] ?? null;

    if (!$recipient_id || !$blood_type || !$blood_stock_id) {
        die('Missing required fields.');
    }

    // Get quantity from selected blood stock
    $stmt = $pdo->prepare("SELECT quantity FROM tb_bloodstocks WHERE blood_stock_id = ?");
    $stmt->execute([$blood_stock_id]);
    $stock = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$stock) {
        die('Invalid blood stock selection.');
    }

    $quantity = $stock['quantity'];

    // Insert into request_bloodstock
    $insert = $pdo->prepare("
        INSERT INTO request_bloodstock 
        (blood_stock_id, request_date, units_requested, status, hospital_id, recipient_id) 
        VALUES (?, NOW(), ?, 'pending', ?, ?)
    ");

    $insert->execute([$blood_stock_id, $quantity, $hospital_id, $recipient_id]);

    header('Location: ../request_blood_form.php');
    exit();
} else {
    echo "Invalid request method.";
}
