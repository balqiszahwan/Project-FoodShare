<?php
<<<<<<< HEAD
session_start();

require_once __DIR__ . '/../../config/database.php';

// Allow staff and admin only
if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'] ?? '', ['staff', 'admin', 'administrator'], true)
) {
    header("Location: ../authentication/login.php");
    exit;
}

// Accept POST only
=======
require_once __DIR__ . '/../../includes/helpers.php';
>>>>>>> cbcf2fbabee0f374b4fe37700a170ec03fecb922
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_users.php'); exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
if (!$id || !in_array($status, ['Active', 'Inactive'], true)) {
    header('Location: manage_users.php?message=invalid'); exit;
}
<<<<<<< HEAD

// Prevent users from deactivating their own account
if ($id === (int)$_SESSION['user_id'] && $status === 'Inactive') {
    header("Location: manage_users.php?message=invalid");
    exit;
}

// Check whether user exists
$check = $pdo->prepare(
    "SELECT user_id FROM users WHERE user_id = ?"
);
$check->execute([$id]);

if (!$check->fetch()) {
    header("Location: manage_users.php?message=invalid");
    exit;
}

// Update user status in MySQL
$stmt = $pdo->prepare(
    "UPDATE users SET status = ? WHERE user_id = ?"
);
$stmt->execute([$status, $id]);

header("Location: manage_users.php?message=updated");
exit;
?>
=======
$found = false;
foreach ($_SESSION['foodshare_users'] as &$user) {
    if ((int)$user['id'] === $id) { $user['status'] = $status; $found = true; break; }
}
unset($user);
header('Location: manage_users.php?message=' . ($found ? 'updated' : 'invalid'));
exit;
>>>>>>> cbcf2fbabee0f374b4fe37700a170ec03fecb922
