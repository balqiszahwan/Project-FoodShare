<?php
session_start();

// Temporary request data for demonstration.
// Data is stored in the session until the database is connected.

if (!isset($_SESSION['foodshare_requests'])) {
    $_SESSION['foodshare_requests'] = [
        [
            'id' => 1,
            'requester' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'food' => 'Rice and canned food',
            'quantity' => '10 packs',
            'date' => '2026-02-10',
            'address' => 'Ayer Keroh, Melaka',
            'reason' => 'Food assistance for family',
            'status' => 'Pending'
        ],
        [
            'id' => 2,
            'requester' => 'Ahmad Hakim',
            'email' => 'ahmad@gmail.com',
            'food' => 'Bread and milk',
            'quantity' => '5 packs',
            'date' => '2026-02-12',
            'address' => 'Batu Berendam, Melaka',
            'reason' => 'Need food assistance',
            'status' => 'Approved'
        ],
        [
            'id' => 3,
            'requester' => 'Nur Farah',
            'email' => 'farah@gmail.com',
            'food' => 'Vegetables',
            'quantity' => '3 bags',
            'date' => '2026-02-15',
            'address' => 'Bukit Beruang, Melaka',
            'reason' => 'Support for household',
            'status' => 'Rejected'
        ]
    ];
}

$requests = $_SESSION['foodshare_requests'];
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $requests = array_filter($requests, function ($request) use ($search) {
        return stripos($request['requester'], $search) !== false
            || stripos($request['food'], $search) !== false
            || stripos($request['status'], $search) !== false;
    });
}

$totalRequests = count($_SESSION['foodshare_requests']);
$pendingRequests = count(array_filter(
    $_SESSION['foodshare_requests'],
    fn($r) => $r['status'] === 'Pending'
));
$approvedRequests = count(array_filter(
    $_SESSION['foodshare_requests'],
    fn($r) => $r['status'] === 'Approved'
));
$rejectedRequests = count(array_filter(
    $_SESSION['foodshare_requests'],
    fn($r) => $r['status'] === 'Rejected'
));

$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Requests | FoodShare</title>

<style>
* { box-sizing: border-box; }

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
    flex-shrink: 0;
    background: #14532d;
    color: white;
    padding: 25px 15px;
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
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin: 25px 0;
}

.summary-card,
.requests-section {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #0000000d;
}

.summary-card h3 {
    color: #666;
    font-size: 14px;
}

.summary-card p {
    color: #14532d;
    font-size: 27px;
    font-weight: bold;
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

button {
    background: #166534;
    color: white;
}

.reset-button, .view-button {
    background: #e5e7eb;
    color: #222;
}

.table-wrapper { overflow-x: auto; }

table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

th, td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th { background: #f5f7f5; }

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status.pending {
    background: #fef3c7;
    color: #92400e;
}

.status.approved {
    background: #dcfce7;
    color: #166534;
}

.status.rejected {
    background: #fee2e2;
    color: #991b1b;
}

.alert {
    padding: 12px;
    border-radius: 6px;
    background: #e0f2fe;
    color: #075985;
    margin: 15px 0;
}

@media (max-width: 900px) {
    .summary-cards { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 650px) {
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
        <a href="../administration/dashboard.php">Dashboard</a>
        <a href="../administration/manage_users.php">Manage Users</a>
        <a href="../administration/manage_donations.php">Manage Donations</a>
        <a href="requests.php" class="active">Manage Requests</a>
        <a href="../reports/reports.php">Reports</a>
        <a href="../authentication/logout.php">Logout</a>
    </nav>
</aside>

<main class="main-content">
<div class="page-content">

    <h1>Manage Requests</h1>
    <p>View and manage food assistance requests.</p>

    <?php if ($message === 'updated'): ?>
        <div class="alert">Request status updated successfully.</div>
    <?php elseif ($message === 'invalid'): ?>
        <div class="alert">Invalid request information or status.</div>
    <?php endif; ?>

    <section class="summary-cards">
        <div class="summary-card">
            <h3>Total Requests</h3>
            <p><?= $totalRequests ?></p>
        </div>

        <div class="summary-card">
            <h3>Pending</h3>
            <p><?= $pendingRequests ?></p>
        </div>

        <div class="summary-card">
            <h3>Approved</h3>
            <p><?= $approvedRequests ?></p>
        </div>

        <div class="summary-card">
            <h3>Rejected</h3>
            <p><?= $rejectedRequests ?></p>
        </div>
    </section>

    <section class="requests-section">
        <h2>Food Requests</h2>

        <form method="GET" action="requests.php" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search requester, food or status..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit">Search</button>
            <a href="requests.php" class="reset-button">Reset</a>
        </form>

        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Requester</th>
                    <th>Food Requested</th>
                    <th>Quantity</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (!empty($requests)): ?>
                <?php foreach ($requests as $request): ?>
                <tr>
                    <td><?= (int)$request['id'] ?></td>

                    <td><?= htmlspecialchars($request['requester']) ?></td>

                    <td><?= htmlspecialchars($request['food']) ?></td>

                    <td><?= htmlspecialchars($request['quantity']) ?></td>

                    <td><?= htmlspecialchars($request['date']) ?></td>

                    <td>
                        <span class="status <?= strtolower($request['status']) ?>">
                            <?= htmlspecialchars($request['status']) ?>
                        </span>
                    </td>

                    <td>
                        <a class="view-button"
                           href="request_details.php?id=<?= (int)$request['id'] ?>">
                            View Details
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No requests found.</td>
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