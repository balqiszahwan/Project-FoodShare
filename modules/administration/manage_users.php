<?php
<<<<<<< HEAD
session_start();

require_once __DIR__ . '/../../config/database.php';

// Allow staff and admin only
if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role_name'], ['staff', 'admin', 'administrator'], true)
) {
    header("Location: ../authentication/login.php");
    exit;
}
=======
require_once __DIR__ . '/../../includes/helpers.php';
>>>>>>> cbcf2fbabee0f374b4fe37700a170ec03fecb922

// Search users
$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        users.user_id,
        users.full_name,
        users.email,
        roles.role_name,
        users.created_at,
        users.status
    FROM users
    INNER JOIN roles
        ON users.role_id = roles.role_id
";

$params = [];

if ($search !== '') {
    $sql .= "
        WHERE users.full_name LIKE ?
        OR users.email LIKE ?
        OR roles.role_name LIKE ?
    ";

    $keyword = "%$search%";
    $params = [$keyword, $keyword, $keyword];
}

$sql .= " ORDER BY users.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Summary statistics
$totalUsers = (int)$pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$activeUsers = (int)$pdo->query(
    "SELECT COUNT(*) FROM users WHERE status = 'Active'"
)->fetchColumn();

$inactiveUsers = (int)$pdo->query(
    "SELECT COUNT(*) FROM users WHERE status = 'Inactive'"
)->fetchColumn();

$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users | FoodShare</title>
<link rel="stylesheet" href="../../css/staff-dashboard.css">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f4;
}
.dashboard-container {
    display: flex;
    min-height: 100vh;
}
.sidebar {
    width: 230px;
    background: #14532d;
    color: white;
    padding: 25px 15px;
    box-sizing: border-box;
}
.sidebar h2 { margin-top: 0; }
.sidebar nav a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin: 5px 0;
    border-radius: 6px;
}
.sidebar nav a:hover,
.sidebar nav a.active {
    background: #166534;
}
.main-content {
    flex: 1;
    min-width: 0;
}
.page-content { padding: 30px; }
.summary-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin: 25px 0;
}
.summary-card, .users-section {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #0000000d;
}
.summary-card h3 { color: #666; font-size: 15px; }
.summary-card p {
    font-size: 28px;
    font-weight: bold;
    color: #14532d;
    margin-bottom: 0;
}
.search-form {
    display: flex;
    gap: 8px;
    margin: 20px 0;
    flex-wrap: wrap;
}
.search-form input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    min-width: 220px;
}
button, .reset-button, .view-button {
    padding: 9px 13px;
    border: 0;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
}
button { background: #166534; color: white; }
.reset-button, .view-button { background: #e5e7eb; color: #222; }
.table-wrapper { overflow-x: auto; }
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}
th, td {
    padding: 13px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
th { background: #f5f7f5; }
.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}
.status.active { background: #dcfce7; color: #166534; }
.status.inactive { background: #fee2e2; color: #991b1b; }
.status-form { margin-top: 8px; }
.status-form select {
    padding: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.alert {
    padding: 12px;
    border-radius: 6px;
    background: #e0f2fe;
    color: #075985;
    margin: 15px 0;
}
@media(max-width: 750px) {
    .dashboard-container { display: block; }
    .sidebar { width: 100%; }
    .summary-cards { grid-template-columns: 1fr; }
    .page-content { padding: 15px; }
}
</style>
</head>

<body>
<div class="dashboard-container">

<aside class="sidebar">
    <h2>FoodShare</h2>
    <p>Administration Panel</p>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_users.php" class="active">Manage Users</a>
        <a href="../donation/donation.php">Manage Donations</a>
        <a href="../request/requests.php">Manage Requests</a>
        <a href="../reports/reports.php">Reports</a>
        <a href="../authentication/logout.php">Logout</a>
    </nav>
</aside>

<main class="main-content">
<div class="page-content">

    <h1>Manage Users</h1>
    <p>View and manage registered FoodShare users.</p>

    <?php if ($message === 'updated'): ?>
        <div class="alert">User status updated successfully.</div>
    <?php elseif ($message === 'invalid'): ?>
        <div class="alert">Invalid user information or status.</div>
    <?php endif; ?>

    <section class="summary-cards">
        <div class="summary-card">
            <h3>Total Users</h3>
            <p><?= $totalUsers ?></p>
        </div>
        <div class="summary-card">
            <h3>Active Users</h3>
            <p><?= $activeUsers ?></p>
        </div>
        <div class="summary-card">
            <h3>Inactive Users</h3>
            <p><?= $inactiveUsers ?></p>
        </div>
    </section>

    <section class="users-section">
        <h2>Registered Users</h2>

        <form method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search name, email or role..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
            <a href="manage_users.php" class="reset-button">Reset</a>
        </form>

        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Date Joined</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($users): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int)$user['user_id'] ?></td>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role_name']) ?></td>
                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                    <td>
                        <span class="status <?= strtolower($user['status']) ?>">
                            <?= htmlspecialchars($user['status']) ?>
                        </span>

                        <form class="status-form"
                              action="update_user_status.php"
                              method="POST">
                            <input type="hidden" name="id"
                                   value="<?= (int)$user['user_id'] ?>">
                            <select name="status">
                                <option value="Active"
                                    <?= $user['status'] === 'Active' ? 'selected' : '' ?>>
                                    Active
                                </option>
                                <option value="Inactive"
                                    <?= $user['status'] === 'Inactive' ? 'selected' : '' ?>>
                                    Inactive
                                </option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                    <td>
                        <a class="view-button"
                           href="view_user.php?id=<?= (int)$user['user_id'] ?>">
                           View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No users found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>

</div>
</main>
</div>
</body>
</html>