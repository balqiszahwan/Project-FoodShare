<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_users.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

if (!$id || !in_array($status, ['Active', 'Inactive'], true)) {
    header("Location: manage_users.php?message=invalid");
    exit;
}

if (!isset($_SESSION['foodshare_users'])) {
    header("Location: manage_users.php?message=invalid");
    exit;
}

$found = false;

foreach ($_SESSION['foodshare_users'] as &$user) {
    if ((int)$user['id'] === $id) {
        $user['status'] = $status;
        $found = true;
        break;
    }
}
unset($user);

if (!$found) {
    header("Location: manage_users.php?message=invalid");
    exit;
}

header("Location: manage_users.php?message=updated");
exit;
?>