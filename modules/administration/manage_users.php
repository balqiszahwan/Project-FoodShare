<?php
session_start();

if (!isset($_SESSION['foodshare_users'])) {
    $_SESSION['foodshare_users'] = [
        [
            'id' => 1,
            'name' => 'Ali Ahmad',
            'email' => 'ali@gmail.com',
            'role' => 'Donor',
            'joined' => '2026-01-10',
            'status' => 'Active'
        ],
        [
            'id' => 2,
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'role' => 'Recipient',
            'joined' => '2026-01-15',
            'status' => 'Active'
        ],
        [
            'id' => 3,
            'name' => 'John Tan',
            'email' => 'john@gmail.com',
            'role' => 'Donor',
            'joined' => '2026-02-01',
            'status' => 'Inactive'
        ],
        [
            'id' => 4,
            'name' => 'Nur Aisyah',
            'email' => 'aisyah@gmail.com',
            'role' => 'Recipient',
            'joined' => '2026-02-05',
            'status' => 'Active'
        ]
    ];
}

$users = $_SESSION['foodshare_users'];
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $users = array_filter($users, function ($user) use ($search) {
        return stripos($user['name'], $search) !== false
            || stripos($user['email'], $search) !== false
            || stripos($user['role'], $search) !== false;
    });
}

$totalUsers = count($_SESSION['foodshare_users']);
$activeUsers = count(array_filter(
    $_SESSION['foodshare_users'],
    fn($u) => $u['status'] === 'Active'
));
$inactiveUsers = $totalUsers - $activeUsers;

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
        <a href="manage_donations.php">Manage Donations</a>
        <a href="manage_requests.php">Manage Requests</a>
        <a href="../reports/reports.php">Reports</a>
        <a href="../../logout.php">Logout</a>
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
                    <td><?= (int)$user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td><?= htmlspecialchars($user['joined']) ?></td>
                    <td>
                        <span class="status <?= strtolower($user['status']) ?>">
                            <?= htmlspecialchars($user['status']) ?>
                        </span>

                        <form class="status-form"
                              action="update_user_status.php"
                              method="POST">
                            <input type="hidden" name="id"
                                   value="<?= (int)$user['id'] ?>">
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
                           href="view_user.php?id=<?= (int)$user['id'] ?>">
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