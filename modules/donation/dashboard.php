
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header("Location: ../authentication/login.php");
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$name = $_SESSION['full_name'];
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending,
        SUM(status = 'Completed') AS completed
     FROM food_donations
     WHERE user_id = ?"
);
$stmt->execute([$userId]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

$total = $stats['total'] ?? 0;
$pending = $stats['pending'] ?? 0;
$completed = $stats['completed'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard | FoodShare</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f7f2;
            color: #26352b;
            font-family: Arial, sans-serif;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .topbar {
    background: white;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 4px 15px #0001;
    margin-bottom: 30px;
}

.topbar h1 {
    margin: 0 0 10px;
    color: #174d35;
    font-size: 28px;
}

.topbar p {
    margin: 0;
    color: #718078;
    font-size: 15px;
}

.section-title {
    color: #174d35;
    margin-bottom: 8px;
}

.description {
    color: #718078;
    margin-top: 0;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 4px 15px #0001;
    border-left: 5px solid #228B22;
}

.card p {
    color: #718078;
    margin: 0;
}

.card h2 {
    color: #174d35;
    font-size: 34px;
    margin: 15px 0 0;
}

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin: 30px 0;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px #0001;
        }

        .card h2 {
            color: #228B22;
            font-size: 32px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .action {
            background: #228B22;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <?php include 'sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>FoodShare Donor</h1>
                <p>Welcome, <?= htmlspecialchars($name) ?>!</p>
            </div>
        </header>

        <h2 class="section-title">Dashboard Overview</h2>
<p class="description">
    Here is a summary of your food donation activities.
</p>
        <section class="cards">
            <div class="card">
                <p>Total Donations</p>
                <h2><?= (int)$total ?></h2>
            </div>

            <div class="card">
                <p>Pending Donations</p>
                <h2><?= (int)$pending ?></h2>
            </div>

            <div class="card">
                <p>Completed Donations</p>
                <h2><?= (int)$completed ?></h2>
            </div>
        </section>

        

    </main>
</div>

</body>
</html>