<?php
require_once __DIR__ . '/../../includes/helpers.php';

$requests = $_SESSION['foodshare_requests'] ?? [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$selectedRequest = null;

if ($id) {
    foreach ($requests as $request) {
        if ((int)$request['id'] === $id) {
            $selectedRequest = $request;
            break;
        }
    }
}

if (!$selectedRequest) {
    header("Location: requests.php?message=invalid");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Request Details | FoodShare</title>

<style>
body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f4f6f4;
}

.container {
    max-width: 800px;
    margin: 20px auto;
    padding: 30px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px #0000000d;
}

h1 { color: #14532d; }

.detail-row {
    padding: 14px 0;
    border-bottom: 1px solid #eee;
}

.detail-row strong {
    display: inline-block;
    width: 160px;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 13px;
}

.pending { background: #fef3c7; color: #92400e; }
.approved { background: #dcfce7; color: #166534; }
.rejected { background: #fee2e2; color: #991b1b; }

select, button {
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    background: #166534;
    color: white;
    border: none;
    cursor: pointer;
}

.back-button {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 15px;
    background: #e5e7eb;
    color: #222;
    text-decoration: none;
    border-radius: 5px;
}
</style>
</head>

<body>

<div class="container">

    <h1>Request Details</h1>
    <p>Full information about the selected food request.</p>

    <div class="detail-row">
        <strong>Request ID:</strong>
        <?= (int)$selectedRequest['id'] ?>
    </div>

    <div class="detail-row">
        <strong>Requester Name:</strong>
        <?= htmlspecialchars($selectedRequest['requester']) ?>
    </div>

    <div class="detail-row">
        <strong>Email:</strong>
        <?= htmlspecialchars($selectedRequest['email']) ?>
    </div>

    <div class="detail-row">
        <strong>Food Requested:</strong>
        <?= htmlspecialchars($selectedRequest['food']) ?>
    </div>

    <div class="detail-row">
        <strong>Quantity:</strong>
        <?= htmlspecialchars($selectedRequest['quantity']) ?>
    </div>

    <div class="detail-row">
        <strong>Request Date:</strong>
        <?= htmlspecialchars($selectedRequest['date']) ?>
    </div>

    <div class="detail-row">
        <strong>Address:</strong>
        <?= htmlspecialchars($selectedRequest['address']) ?>
    </div>

    <div class="detail-row">
        <strong>Reason:</strong>
        <?= htmlspecialchars($selectedRequest['reason']) ?>
    </div>

    <div class="detail-row">
        <strong>Current Status:</strong>
        <span class="status <?= strtolower($selectedRequest['status']) ?>">
            <?= htmlspecialchars($selectedRequest['status']) ?>
        </span>
    </div>

    <h2>Update Request Status</h2>

    <form action="update_request_status.php" method="POST">

        <input type="hidden" name="id"
               value="<?= (int)$selectedRequest['id'] ?>">

        <select name="status" required>
            <option value="Pending"
                <?= $selectedRequest['status'] === 'Pending' ? 'selected' : '' ?>>
                Pending
            </option>

            <option value="Approved"
                <?= $selectedRequest['status'] === 'Approved' ? 'selected' : '' ?>>
                Approved
            </option>

            <option value="Rejected"
                <?= $selectedRequest['status'] === 'Rejected' ? 'selected' : '' ?>>
                Rejected
            </option>
        </select>

        <button type="submit">Update Status</button>
    </form>

    <a href="requests.php" class="back-button">Back to Requests</a>

</div>

</body>
</html>