<?php
require_once __DIR__ . '/../../includes/helpers.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: requests.php");
    exit;
}

// Get submitted information
$requestId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

// Validate submitted information
$allowedActions = ['approve', 'reject'];

if (
    !$requestId ||
    !in_array($action, $allowedActions, true)
) {
    header("Location: requests.php?message=invalid");
    exit;
}

// Check whether temporary request data exists
if (!isset($_SESSION['foodshare_requests'])) {
    header("Location: requests.php?message=invalid");
    exit;
}

// Convert admin action into request status
$newStatus = ($action === 'approve') ? 'Approved' : 'Rejected';

$found = false;

// Update the selected request
foreach ($_SESSION['foodshare_requests'] as &$request) {

    if ((int)$request['id'] === $requestId) {
        $request['status'] = $newStatus;
        $found = true;
        break;
    }
}

unset($request);

// Redirect after processing
if (!$found) {
    header("Location: requests.php?message=invalid");
    exit;
}

header("Location: requests.php?message=updated");
exit;
?>