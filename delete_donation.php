
<?php
session_start();

require_once __DIR__ . '/../../includes/helpers.php';

// Get donation ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Initialize donation session
if (!isset($_SESSION['foodshare_donations'])) {
    $_SESSION['foodshare_donations'] = [];
}

// Find donation
$index = null;

foreach ($_SESSION['foodshare_donations'] as $i => $d) {

    if ((int)$d['id'] === $id) {
        $index = $i;
        break;
    }
}

// Check if donation exists
if ($index === null) {
    http_response_code(404);
    die('Donation not found. <a href="donation.php">Back</a>');
}

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Confirm deletion
    if (isset($_POST['confirm'])) {

        array_splice($_SESSION['foodshare_donations'], $index, 1);

        $_SESSION['flash'] = [
            'type' => 'success',
            'title' => 'Donation deleted',
            'message' => 'The donation was removed from the temporary list.'
        ];

    }

    // Redirect to donation list
    header('Location: donation.php');
    exit;
}

// Get donation details
$d = $_SESSION['foodshare_donations'][$index];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Delete Donation | FoodShare</title>

    <link rel="stylesheet" href="../../css/staff-dashboard.css">

    <style>

        .box {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
        }

        .box button,
        .box a {
            display: inline-block;
            padding: 11px 17px;
            border: 0;
            border-radius: 6px;
            margin: 12px 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .delete {
            background: #b83232;
            color: #fff;
        }

        .cancel {
            background: #e5e7eb;
            color: #222;
        }

    </style>

</head>

<body>

    <div class="box">

        <h1>Delete Donation</h1>

        <p>
            Are you sure you want to delete this donation?
        </p>

        <h3>
            <?= htmlspecialchars($d['food_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </h3>

        <form method="post">

            <button
                class="delete"
                type="submit"
                name="confirm"
                value="1"
            >
                Yes, Delete
            </button>

            <button
                class="cancel"
                type="submit"
                name="cancel"
                value="1"
            >
                Cancel
            </button>

        </form>

    </div>

</body>
</html>
