
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Staff and Admin access only
if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'] ?? '', ['staff', 'admin', 'administrator'], true)
) {
    header("Location: ../authentication/login.php");
    exit();
}

// CSRF protection
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$message = $_GET['message'] ?? '';

// Handle request approval and rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $requestId = (int)($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($requestId > 0 && in_array($action, ['approve', 'reject'], true)) {

        $newStatus = $action === 'approve' ? 'Approved' : 'Rejected';

        $stmt = $pdo->prepare(
            "UPDATE food_requests
             SET request_status_id = (
                 SELECT requested_status_id
                 FROM request_statuses
                 WHERE status_name = ?
             )
             WHERE request_id = ?
             AND request_status_id = (
                 SELECT requested_status_id
                 FROM request_statuses
                 WHERE status_name = 'Pending'
             )"
        );

        $stmt->execute([$newStatus, $requestId]);

        $message = $stmt->rowCount() > 0
            ? "Request successfully " . strtolower($newStatus) . "."
            : "Request was not updated.";
    }

    header("Location: manage_requests.php?message=" . urlencode($message));
    exit();
}

// Get all requests
$sql = "
    SELECT
        fr.request_id,
        u.full_name,
        u.email,
        fr.food_name,
        fr.quantity,
        fr.request_date,
        fr.delivery_address,
        fr.reason,
        rs.status_name
    FROM food_requests fr
    INNER JOIN users u
        ON fr.user_id = u.user_id
    INNER JOIN request_statuses rs
        ON fr.request_status_id = rs.requested_status_id
    ORDER BY fr.created_at DESC
";

$requests = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Requests | FoodShare</title>
<link rel="stylesheet" href="../../css/staff-dashboard.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f5;
    color: #26352c;
}

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
            color: #176b45;
        }

        .subtitle {
            color: #718078;
        }

        .back {
            color: white;
            background: #176b45;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .message {
            padding: 13px;
            margin-bottom: 18px;
            background: #e1f4e8;
            color: #176b45;
            border-radius: 7px;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e8eee9;
            vertical-align: top;
        }

        th {
            background: #176b45;
            color: white;
        }

        .status {
            font-weight: bold;
        }

        .pending { color: #d18a16; }
        .approved { color: #16834b; }
        .rejected { color: #d33b3b; }
        .other { color: #526b9b; }

        .actions {
            display: flex;
            gap: 7px;
        }

        button {
            border: none;
            padding: 8px 11px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .approve { background: #198754; }
        .reject { background: #dc3545; }

        button:hover {
            opacity: 0.85;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #718078;
        }

        .address {
            max-width: 200px;
            white-space: normal;
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <div class="container">

    <div class="header">
        <div>
            <h1>Manage Requests</h1>
            <p class="subtitle">Review and manage recipient food requests.</p>
        </div>

        <a href="dashboard.php" class="back">Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="message"><?= e($message) ?></div>
    <?php endif; ?>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Recipient</th>
                    <th>Email</th>
                    <th>Food Name</th>
                    <th>Quantity</th>
                    <th>Request Date</th>
                    <th>Delivery Address</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($requests)): ?>
                <tr>
                    <td colspan="10" class="empty">No requests found.</td>
                </tr>
            <?php else: ?>

                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?= e($request['request_id']) ?></td>
                        <td><?= e($request['full_name']) ?></td>
                        <td><?= e($request['email']) ?></td>
                        <td><?= e($request['food_name']) ?></td>
                        <td><?= e($request['quantity']) ?></td>
                        <td><?= e($request['request_date']) ?></td>

                        <td class="address">
                            <?= e($request['delivery_address']) ?>
                        </td>

                        <td><?= e($request['reason']) ?></td>

                        <td>
                            <?php
                            $statusClass = strtolower($request['status_name']);
                            $statusClass = in_array(
                                $statusClass,
                                ['pending', 'approved', 'rejected'],
                                true
                            ) ? $statusClass : 'other';
                            ?>

                            <span class="status <?= e($statusClass) ?>">
                                <?= e($request['status_name']) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($request['status_name'] === 'Pending'): ?>

                                <div class="actions">

                                    <form method="POST">
                                        <input type="hidden" name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']) ?>">

                                        <input type="hidden" name="request_id"
                                            value="<?= e($request['request_id']) ?>">

                                        <input type="hidden" name="action" value="approve">

                                        <button class="approve" type="submit">
                                            Approve
                                        </button>
                                    </form>

                                    <form method="POST">
                                        <input type="hidden" name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']) ?>">

                                        <input type="hidden" name="request_id"
                                            value="<?= e($request['request_id']) ?>">

                                        <input type="hidden" name="action" value="reject">

                                        <button class="reject" type="submit">
                                            Reject
                                        </button>
                                    </form>

                                </div>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

        </div>

    </main>

</div>

</body>
</html>