<?php
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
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
            "INSERT INTO users (role_id, full_name, email, password_hash)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $role_data['role_id'],
            $name,
            $email,
            $password_hash
        ]);

        echo "Registration successful!";
        echo '<br><a href="login.php">Login here</a>';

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
