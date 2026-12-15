<?php
require_once __DIR__ . '/../../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: requests.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

$allowedStatuses = ['Pending', 'Approved', 'Rejected'];

if (!$id || !in_array($status, $allowedStatuses, true)) {
    header("Location: requests.php?message=invalid");
    exit;
}

if (!isset($_SESSION['foodshare_requests'])) {
    header("Location: requests.php?message=invalid");
    exit;
}

$found = false;

foreach ($_SESSION['foodshare_requests'] as &$request) {
    if ((int)$request['id'] === $id) {
        $request['status'] = $status;
        $found = true;
        break;
    }
}

unset($request);

if (!$found) {
    header("Location: requests.php?message=invalid");
    exit;
}

header("Location: requests.php?message=updated");
exit;
?>