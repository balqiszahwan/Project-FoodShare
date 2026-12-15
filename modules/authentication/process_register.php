
<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone_number'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role = $_POST['role'] ?? '';

$errors = [];

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match!";
}

if (!in_array($role, ['donor', 'recipient'], true)) {
    $errors[] = "Invalid role selected!";
}

if (!empty($errors)) {
    $_SESSION['auth_errors'] = $errors;
    $_SESSION['auth_old'] = [
        'name' => $name,
        'email' => $email,
        'phone_number' => $phone,
        'role' => $role
    ];
    header("Location: register.php");
    exit();
}

try {
    $stmt = $pdo->prepare(
        "SELECT role_id FROM roles WHERE role_name = ?"
    );
    $stmt->execute([$role]);
    $role_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$role_data) {
        throw new Exception("Role not found!");
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (role_id, full_name, email, phone, password_hash)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $role_data['role_id'],
        $name,
        $email,
        $phone,
        $password_hash
    ]);

    header("Location: login.php?registered=1");
    exit();

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $errors[] = "This email is already registered!";
    } else {
        $errors[] = "Registration failed. Please try again.";
    }
} catch (Exception $e) {
    $errors[] = $e->getMessage();
}

$_SESSION['auth_errors'] = $errors;
$_SESSION['auth_old'] = [
    'name' => $name,
    'email' => $email,
    'phone_number' => $phone,
    'role' => $role
];

header("Location: register.php");
exit();
?>
<?php
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone_number'] ?? '');
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // Check password confirmation
    if ($password !== $confirm_password) {
        die("Passwords do not match!");
    }

    // Check selected role
    if (!in_array($role, ['donor', 'recipient'], true)) {
        die("Invalid role selected!");
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Get role ID
        $stmt = $pdo->prepare(
            "SELECT role_id FROM roles WHERE role_name = ?"
        );
        $stmt->execute([$role]);

        $role_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$role_data) {
            die("Role not found!");
        }

        // Insert new user
        $stmt = $pdo->prepare(
            "INSERT INTO users (role_id, full_name, email, phone, password_hash)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $role_data['role_id'],
            $name,
            $email,
            $phone,
            $password_hash
        ]);

        header("Location: login.php?registered=1");
        exit();

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            die("This email is already registered!");
        }

        die("Registration failed: " . $e->getMessage());
    }

} else {
    echo "Invalid request!";
}
?>
