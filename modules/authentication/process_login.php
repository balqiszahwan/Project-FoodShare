
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare(
    "SELECT users.user_id, users.full_name,
            users.email, users.password_hash,
            roles.role_name
     FROM users
     INNER JOIN roles
     ON users.role_id = roles.role_id
     WHERE users.email = ?"
);

$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password_hash'])) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role_name'];

    if ($user['role_name'] === 'donor') {
    header("Location: ../donation/dashboard.php");
} elseif ($user['role_name'] === 'recipient') {
    header("Location: ../request/requests.php");
} else {
    header("Location: ../administration/dashboard.php");
}

    exit();

} else {
    $_SESSION['auth_errors'] = ['Invalid email or password!'];
    header("Location: login.php");
    exit();
}
?>
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find user by email
    $stmt = $pdo->prepare(
        "SELECT users.user_id, users.full_name,
                users.email, users.password_hash,
                roles.role_name
         FROM users
         INNER JOIN roles
         ON users.role_id = roles.role_id
         WHERE users.email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify password
    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role_name'];

        echo "Login successful!";
        echo "<br>Welcome, " . htmlspecialchars($user['full_name']);

    } else {
        echo "Invalid email or password!";
    }

} else {
    echo "Invalid request!";
}
?>
