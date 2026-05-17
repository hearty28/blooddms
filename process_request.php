<?php
session_start();
require_once '../../database/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['login_type'] !== 'hospital') {
    die("Access denied. Not logged in as a hospital.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['action'])) {
    $request_id = (int)$_POST['request_id'];
    $action = $_POST['action'];
    $recipient_hospital_id = $_SESSION['user_id'];

    // Fetch the request and related blood stock info
    $stmt = $pdo->prepare("
        SELECT 
            r.blood_stock_id,
            r.recipient_id,
            r.hospital_id AS requesting_hospital_id,
            CAST(r.units_requested AS UNSIGNED) AS quantity_requested,
            r.status,
            bs.donation_id,
            bs.quantity AS available_quantity,
            bs.blood_type,
            bs.added_date
        FROM request_bloodstock r
        JOIN tb_bloodstocks bs ON r.blood_stock_id = bs.blood_stock_id
        WHERE r.request_id = :request_id
        FOR UPDATE
    ");
    $stmt->execute(['request_id' => $request_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$request) {
        die("Request not found!");
    }

    if ($request['recipient_id'] != $recipient_hospital_id) {
        die("This request does not belong to your hospital.");
    }

    if (strtolower($request['status']) !== 'pending') {
        die("This request is already processed.");
    }

    try {
        $pdo->beginTransaction();

        if ($action === 'accept') {
            // Check stock availability
            if ($request['available_quantity'] < $request['quantity_requested']) {
                throw new Exception("Not enough stock to fulfill this request.");
            }

            // 1️⃣ Update request status to Accepted
            $stmt = $pdo->prepare("
                UPDATE request_bloodstock 
                SET status = 'Accepted', accepted_date = NOW()
                WHERE request_id = :request_id
            ");
            $stmt->execute(['request_id' => $request_id]);

            // 2️⃣ Reduce quantity in sending hospital's stock
            $stmt = $pdo->prepare("
                UPDATE tb_bloodstocks 
                SET quantity = quantity - :qty
                WHERE blood_stock_id = :blood_stock_id AND hospital_id = :hospital_id
            ");
            $stmt->execute([
                'qty' => $request['quantity_requested'],
                'blood_stock_id' => $request['blood_stock_id'],
                'hospital_id' => $recipient_hospital_id
            ]);

            // 3️⃣ Insert stock for requesting hospital
            $stmt = $pdo->prepare("
                INSERT INTO tb_bloodstocks (hospital_id, donation_id, quantity, blood_type, added_date)
                VALUES (:hospital_id, :donation_id, :quantity, :blood_type, :added_date)
            ");
            $stmt->execute([
                'hospital_id' => $request['requesting_hospital_id'],
                'donation_id' => $request['donation_id'],
                'quantity' => $request['quantity_requested'],
                'blood_type' => $request['blood_type'],
                'added_date' => $request['added_date']
            ]);

            $pdo->commit();

            // Redirect with success message
            header('Location: ../hospital_dashboard.php?status=accepted');
            exit();

        } elseif ($action === 'reject') {
            // Reject the request
            $stmt = $pdo->prepare("
                UPDATE request_bloodstock 
                SET status = 'Rejected', rejected_date = NOW()
                WHERE request_id = :request_id
            ");
            $stmt->execute(['request_id' => $request_id]);

            $pdo->commit();

            // Redirect with rejected message
            header('Location: ../hospital_dashboard.php?status=rejected');
            exit();
        }

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error processing request: " . $e->getMessage());
    }

} else {
    die("Invalid request.");
}
?>