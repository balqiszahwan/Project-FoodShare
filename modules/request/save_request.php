<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'recipient') {
    header("Location: ../authentication/login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: submit_request.php");
    exit();
}

$foodName = trim($_POST['food_name'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$address = trim($_POST['delivery_address'] ?? '');
$reason = trim($_POST['reason'] ?? '');

if ($foodName === '' || $quantity === '' || $address === '' || $reason === '') {
    header("Location: submit_request.php?message=empty");
    exit();
}

try {
    $statusStmt = $pdo->prepare(
        "SELECT requested_status_id
         FROM request_statuses
         WHERE status_name = 'Pending'"
    );
    $statusStmt->execute();
    $pendingStatusId = $statusStmt->fetchColumn();

    if (!$pendingStatusId) {
        throw new Exception("Pending status not found.");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO food_requests
        (user_id, food_name, quantity, request_date,
         delivery_address, reason, request_status_id)
        VALUES (?, ?, ?, CURRENT_DATE, ?, ?, ?)"
    );

    $stmt->execute([
        $_SESSION['user_id'],
        $foodName,
        $quantity,
        $address,
        $reason,
        $pendingStatusId
    ]);

    header("Location: my_requests.php?message=success");
    exit();

} catch (Exception $e) {
    error_log($e->getMessage());
    header("Location: submit_request.php?message=error");
    exit();
}
?>
