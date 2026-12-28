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

$message = '';

if (isset($_GET['message'])) {
    $message = $_GET['message'];
}

// Handle approval and rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $donationId = (int)($_POST['donation_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($donationId > 0 && in_array($action, ['approve', 'reject'], true)) {

        $newStatus = $action === 'approve' ? 'Approved' : 'Rejected';

        $stmt = $pdo->prepare(
            "UPDATE food_donations
             SET status = ?
             WHERE donation_id = ? AND status = 'Pending'"
        );

        $stmt->execute([$newStatus, $donationId]);

        $message = $stmt->rowCount() > 0
            ? "Donation successfully " . strtolower($newStatus) . "."
            : "Donation was not updated.";
    }

    header("Location: manage_donations.php?message=" . urlencode($message));
    exit();
}

// Get all donations
$sql = "
    SELECT
        fd.donation_id,
        u.full_name,
        fc.category_name,
        fd.food_name,
        fd.quantity,
        fd.expiry_date,
        fd.status,
        fd.created_at
    FROM food_donations fd
    INNER JOIN users u ON fd.user_id = u.user_id
    INNER JOIN food_categories fc ON fd.category_id = fc.category_id
    ORDER BY fd.created_at DESC
";

$donations = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donations | FoodShare</title>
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
            max-width: 1200px;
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
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e8eee9;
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
    </style>
</head>

<body>

<div class="dashboard-container">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <div class="container">

    <div class="header">
        <div>
            <h1>Manage Donations</h1>
            <p class="subtitle">Review and manage food donations.</p>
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
                    <th>Donor</th>
                    <th>Category</th>
                    <th>Food Name</th>
                    <th>Quantity</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($donations)): ?>
                <tr>
                    <td colspan="8" class="empty">No donations found.</td>
                </tr>
            <?php else: ?>

                <?php foreach ($donations as $donation): ?>
                    <tr>
                        <td><?= e($donation['donation_id']) ?></td>
                        <td><?= e($donation['full_name']) ?></td>
                        <td><?= e($donation['category_name']) ?></td>
                        <td><?= e($donation['food_name']) ?></td>
                        <td><?= e($donation['quantity']) ?></td>
                        <td><?= e($donation['expiry_date']) ?></td>

                        <td>
                            <?php
                            $statusClass = strtolower($donation['status']);
                            $statusClass = in_array(
                                $statusClass,
                                ['pending', 'approved', 'rejected'],
                                true
                            ) ? $statusClass : 'other';
                            ?>
                            <span class="status <?= e($statusClass) ?>">
                                <?= e($donation['status']) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($donation['status'] === 'Pending'): ?>
                                <div class="actions">

                                    <form method="POST">
                                        <input type="hidden" name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="donation_id"
                                            value="<?= e($donation['donation_id']) ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button class="approve" type="submit">
                                            Approve
                                        </button>
                                    </form>

                                    <form method="POST">
                                        <input type="hidden" name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="donation_id"
                                            value="<?= e($donation['donation_id']) ?>">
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