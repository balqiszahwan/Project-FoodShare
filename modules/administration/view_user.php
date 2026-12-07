<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Temporary user data.
// Will be connected to MySQL later.

$users = [
    1 => [
        "name" => "Ahmad Zainal",
        "email" => "ahmad@gmail.com",
        "role" => "Donor",
        "status" => "Active",
        "phone" => "0123456789",
        "date" => "2026-11-01"
    ],

    2 => [
        "name" => "Nur Imani",
        "email" => "nurimani@gmail.com",
        "role" => "Recipient",
        "status" => "Active",
        "phone" => "0134567890",
        "date" => "2026-11-03"
    ],

    3 => [
        "name" => "Amirul Hakim",
        "email" => "amirul@gmail.com",
        "role" => "Recipient",
        "status" => "Inactive",
        "phone" => "0145678901",
        "date" => "2026-11-05"
    ],

    4 => [
        "name" => "Siti Aminah",
        "email" => "siti@gmail.com",
        "role" => "Donor",
        "status" => "Active",
        "phone" => "0156789012",
        "date" => "2026-11-07"
    ],

    5 => [
        "name" => "Muhammad Faris",
        "email" => "faris@gmail.com",
        "role" => "Recipient",
        "status" => "Active",
        "phone" => "0167890123",
        "date" => "2026-11-09"
    ]
];

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$user = ($userId !== false && $userId !== null)
    ? ($users[$userId] ?? null)
    : null;

if (!$user) {
    http_response_code(404);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Details | FoodShare</title>

    <link rel="stylesheet" href="../../css/staff-dashboard.css">

    <style>
        .details-content {
            padding: 30px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #285b40;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #777;
        }

        .details-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 750px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .user-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #285b40;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row strong {
            color: #285b40;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .active {
            background: #e2f5e9;
            color: #218348;
        }

        .inactive {
            background: #ffe8e8;
            color: #c0392b;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 18px;
            background: #285b40;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .not-found {
            background: white;
            padding: 30px;
            border-radius: 12px;
            color: #b33;
        }

        @media(max-width: 600px) {
            .details-content {
                padding: 15px;
            }

            .detail-row {
                flex-direction: column;
            }
        }
    </style>

</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="logo">
            <h2>FoodShare</h2>
            <p>Food Surplus Sharing System</p>
        </div>

        <div class="sidebar-label">ADMIN PORTAL</div>

        <nav class="navigation">

            <a href="dashboard.php" class="nav-link">
                <span>▦</span> Dashboard
            </a>

            <a href="manage_users.php" class="nav-link active">
                <span>♙</span> Manage Users
            </a>

            <a href="../../donation.php" class="nav-link">
                <span>🎁</span> Manage Donations
            </a>

            <a href="../request/requests.php" class="nav-link">
                <span>▤</span> Manage Requests
            </a>

            <a href="../reports/reports.html" class="nav-link">
                <span>▥</span> Reports
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sdg">
                <strong>1</strong>
                <div>
                    <b>NO POVERTY</b>
                    <small>Supporting SDG Target 1.2</small>
                </div>
            </div>

            <a href="../authentication/logout.php" class="logout">
                ↪ Log out
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <button class="menu-button" id="menuButton">
                ☰
            </button>

            <div class="welcome">
                <h1>User Details</h1>
                <p>FoodShare administration portal</p>
            </div>

            <div class="topbar-right">
                <div class="profile-avatar">ST</div>
            </div>

        </header>

        <section class="details-content">

            <div class="page-heading">
                <h1>User Information</h1>
                <p>View registered user information.</p>
            </div>

            <?php if ($user): ?>

                <div class="details-card">

                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>

                    <h2>
                        <?= htmlspecialchars($user['name']) ?>
                    </h2>

                    <p>
                        User ID: #<?= (int)$userId ?>
                    </p>

                    <br>

                    <div class="detail-row">
                        <strong>Full Name</strong>
                        <span><?= htmlspecialchars($user['name']) ?></span>
                    </div>

                    <div class="detail-row">
                        <strong>Email Address</strong>
                        <span><?= htmlspecialchars($user['email']) ?></span>
                    </div>

                    <div class="detail-row">
                        <strong>Phone Number</strong>
                        <span><?= htmlspecialchars($user['phone']) ?></span>
                    </div>

                    <div class="detail-row">
                        <strong>User Role</strong>
                        <span><?= htmlspecialchars($user['role']) ?></span>
                    </div>

                    <div class="detail-row">
                        <strong>Account Status</strong>

                        <span class="status <?= strtolower($user['status']) ?>">
                            <?= htmlspecialchars($user['status']) ?>
                        </span>
                    </div>

                    <div class="detail-row">
                        <strong>Registration Date</strong>
                        <span><?= htmlspecialchars($user['date']) ?></span>
                    </div>

                    <a href="manage_users.php" class="back-button">
                        ← Back to Manage Users
                    </a>

                </div>

            <?php else: ?>

                <div class="not-found">
                    <h2>User Not Found</h2>
                    <p>The requested user record does not exist.</p>

                    <a href="manage_users.php" class="back-button">
                        Back to Manage Users
                    </a>
                </div>

            <?php endif; ?>

        </section>

        <footer>
            <p>© <?= date("Y") ?> FoodShare. All Rights Reserved.</p>
        </footer>

    </main>

</div>

<script src="../../includes/js/staff-dashboard.js"></script>

</body>
</html>