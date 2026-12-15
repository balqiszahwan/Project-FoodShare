<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Only Staff and Administrator can load report data.
$allowedRoles = ['staff', 'admin', 'administrator'];
$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['user_id']) || !in_array($role, $allowedRoles, true)) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied"]);
    exit;
}

require_once __DIR__ . '/../../config/database.php';

try {
    // ---- Summary cards ----
    $totalDonations = (int)$pdo->query(
        "SELECT COUNT(*) FROM food_donations"
    )->fetchColumn();

    $totalRequests = (int)$pdo->query(
        "SELECT COUNT(*) FROM food_requests"
    )->fetchColumn();

    // Status names come from request_statuses (Pending / Approved / Rejected / Fulfilled)
    $statusCounts = $pdo->query(
        "SELECT LOWER(rs.status_name) AS status_name, COUNT(*) AS total
         FROM food_requests fr
         INNER JOIN request_statuses rs
            ON fr.request_status_id = rs.requested_status_id
         GROUP BY rs.status_name"
    )->fetchAll(PDO::FETCH_KEY_PAIR);

    $pendingRequests   = (int)($statusCounts['pending'] ?? 0);
    $completedRequests = (int)($statusCounts['fulfilled'] ?? 0)
                       + (int)($statusCounts['completed'] ?? 0);

    // ---- Last 6 months ----
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $key = date('Y-m', strtotime("first day of -$i month"));
        $months[$key] = [
            "month"     => date('M', strtotime($key . '-01')),
            "donations" => 0,
            "requests"  => 0,
            "status"    => ($i === 0) ? "In Progress" : "Completed"
        ];
    }
    $since = array_key_first($months) . '-01';

    $stmt = $pdo->prepare(
        "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) AS total
         FROM food_donations
         WHERE created_at >= ?
         GROUP BY ym"
    );
    $stmt->execute([$since]);
    foreach ($stmt->fetchAll(PDO::FETCH_KEY_PAIR) as $ym => $total) {
        if (isset($months[$ym])) {
            $months[$ym]["donations"] = (int)$total;
        }
    }

    $stmt = $pdo->prepare(
        "SELECT DATE_FORMAT(request_date, '%Y-%m') AS ym, COUNT(*) AS total
         FROM food_requests
         WHERE request_date >= ?
         GROUP BY ym"
    );
    $stmt->execute([$since]);
    foreach ($stmt->fetchAll(PDO::FETCH_KEY_PAIR) as $ym => $total) {
        if (isset($months[$ym])) {
            $months[$ym]["requests"] = (int)$total;
        }
    }

    echo json_encode([
        "totalDonations"    => $totalDonations,
        "totalRequests"     => $totalRequests,
        "completedRequests" => $completedRequests,
        "pendingRequests"   => $pendingRequests,
        "monthlyReports"    => array_values($months)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to load report"]);
}