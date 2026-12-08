
<?php
require_once __DIR__ . '/../../config/database.php';

// Check PDO connection
if (!isset($pdo) || !($pdo instanceof PDO)) {
    die("PDO database connection not found.");
}

$table = "donations";

// Get table columns
try {
    $columnQuery = $pdo->query("SHOW COLUMNS FROM `$table`");
    $columns = $columnQuery->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}

// Find matching column names
function findColumn($columns, $names) {
    foreach ($names as $name) {
        foreach ($columns as $column) {
            if (strtolower($column) === strtolower($name)) {
                return $column;
            }
        }
    }
    return null;
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$idColumn = findColumn($columns, ['donation_id', 'id']);
$donorColumn = findColumn($columns, ['donor_name', 'name']);
$categoryColumn = findColumn($columns, ['category', 'category_name']);
$quantityColumn = findColumn($columns, ['quantity', 'donation_quantity']);
$expiryColumn = findColumn($columns, ['expiry_date', 'expiration_date']);
$statusColumn = findColumn($columns, ['status', 'donation_status']);
$descriptionColumn = findColumn($columns, ['description']);

if (!$idColumn) {
    die("Donation ID column not found.");
}

$message = "";

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0) {

        // APPROVE / REJECT
        if (in_array($action, ['approve', 'reject']) && $statusColumn) {

            $status = $action === 'approve' ? 'Approved' : 'Rejected';

            $stmt = $pdo->prepare(
                "UPDATE `$table`
                 SET `$statusColumn` = ?
                 WHERE `$idColumn` = ?"
            );

            $stmt->execute([$status, $id]);

            $message = "Donation status updated successfully.";
        }

        // DELETE
        elseif ($action === 'delete') {

            $stmt = $pdo->prepare(
                "DELETE FROM `$table`
                 WHERE `$idColumn` = ?"
            );

            $stmt->execute([$id]);

            $message = "Donation deleted successfully.";
        }

        // UPDATE
        elseif ($action === 'update') {

            $editableFields = [
                'donor_name' => $donorColumn,
                'category' => $categoryColumn,
                'quantity' => $quantityColumn,
                'expiry_date' => $expiryColumn,
                'description' => $descriptionColumn,
                'status' => $statusColumn
            ];

            $updates = [];
            $values = [];

            foreach ($editableFields as $field => $column) {

                if ($column && isset($_POST[$field])) {

                    $updates[] = "`$column` = ?";
                    $values[] = $_POST[$field];
                }
            }

            if (!empty($updates)) {

                $values[] = $id;

                $sql = "UPDATE `$table` SET " .
                       implode(', ', $updates) .
                       " WHERE `$idColumn` = ?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute($values);

                $message = "Donation updated successfully.";
            }
        }
    }

    // Redirect after action
    header("Location: manage_donation.php?message=" . urlencode($message));
    exit;
}

// Get success message
$message = $_GET['message'] ?? '';

// Get donation for editing
$editRecord = null;

if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = $pdo->prepare(
        "SELECT * FROM `$table`
         WHERE `$idColumn` = ?"
    );

    $stmt->execute([$editId]);
    $editRecord = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all donations
$stmt = $pdo->query(
    "SELECT * FROM `$table`
     ORDER BY `$idColumn` DESC"
);

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Donation | FoodShare</title>

<link rel="stylesheet" href="../../css/style.css">

<style>

.manage-container {
    padding: 30px;
    color: #333;
}

.manage-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.manage-header h2 {
    font-size: 26px;
    margin: 0;
}

.search-box {
    padding: 11px;
    width: 280px;
    max-width: 100%;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-bottom: 20px;
}

.table-wrapper {
    overflow-x: auto;
}

.donation-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.donation-table th,
.donation-table td {
    padding: 13px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

.donation-table th {
    background: #198754;
    color: white;
}

.donation-table tr:hover {
    background: #f8f9fa;
}

.btn {
    padding: 8px 11px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    font-size: 13px;
    margin: 2px;
}

.btn-add,
.btn-approve {
    background: #198754;
    color: white;
}

.btn-edit {
    background: #ffc107;
    color: #222;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-reject {
    background: #6c757d;
    color: white;
}

.message {
    padding: 12px;
    background: #d1e7dd;
    color: #0f5132;
    margin-bottom: 20px;
    border-radius: 5px;
}

.edit-form {
    background: white;
    padding: 20px;
    margin-bottom: 25px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.edit-form input,
.edit-form textarea,
.edit-form select {
    display: block;
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.status {
    font-weight: bold;
}

</style>

</head>

<body>

<div class="manage-container">

    <!-- HEADER -->

    <div class="manage-header">

        <h2>Manage Donation</h2>

        <a href="donation.php" class="btn btn-add">
            + Add Donation
        </a>

    </div>

    <!-- MESSAGE -->

    <?php if ($message): ?>

        <div class="message">
            <?= e($message) ?>
        </div>

    <?php endif; ?>


    <!-- EDIT FORM -->

    <?php if ($editRecord): ?>

        <div class="edit-form">

            <h3>Edit Donation</h3>

            <form method="POST">

                <input type="hidden" name="id"
                    value="<?= e($editRecord[$idColumn]) ?>">

                <input type="hidden" name="action" value="update">

                <?php
                $editFields = [
                    'donor_name' => ['Donor Name', $donorColumn, 'text'],
                    'category' => ['Category', $categoryColumn, 'text'],
                    'quantity' => ['Quantity', $quantityColumn, 'number'],
                    'expiry_date' => ['Expiry Date', $expiryColumn, 'date'],
                    'description' => ['Description', $descriptionColumn, 'textarea']
                ];

                foreach ($editFields as $field => $info):

                    [$label, $column, $type] = $info;

                    if ($column):
                ?>

                    <label><?= e($label) ?></label>

                    <?php if ($type === 'textarea'): ?>

                        <textarea name="<?= e($field) ?>"><?= e($editRecord[$column]) ?></textarea>

                    <?php else: ?>

                        <input
                            type="<?= e($type) ?>"
                            name="<?= e($field) ?>"
                            value="<?= e($editRecord[$column]) ?>"
                        >

                    <?php endif; ?>

                <?php
                    endif;
                endforeach;
                ?>

                <button type="submit" class="btn btn-approve">
                    Save Changes
                </button>

                <a href="manage_donation.php" class="btn btn-reject">
                    Cancel
                </a>

            </form>

        </div>

    <?php endif; ?>


    <!-- SEARCH -->

    <input
        type="text"
        id="searchDonation"
        class="search-box"
        placeholder="Search donation..."
        onkeyup="searchDonation()"
    >


    <!-- DONATION TABLE -->

    <div class="table-wrapper">

        <table class="donation-table" id="donationTable">

            <thead>

                <tr>
                    <th>Donation ID</th>
                    <th>Donor Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            <?php if (!empty($donations)): ?>

                <?php foreach ($donations as $row): ?>

                    <tr>

                        <td>
                            <?= e($row[$idColumn]) ?>
                        </td>

                        <td>
                            <?= e($donorColumn ? $row[$donorColumn] : '-') ?>
                        </td>

                        <td>
                            <?= e($categoryColumn ? $row[$categoryColumn] : '-') ?>
                        </td>

                        <td>
                            <?= e($quantityColumn ? $row[$quantityColumn] : '-') ?>
                        </td>

                        <td>
                            <?= e($expiryColumn ? $row[$expiryColumn] : '-') ?>
                        </td>

                        <td class="status">
                            <?= e($statusColumn ? $row[$statusColumn] : '-') ?>
                        </td>

                        <td>

                            <a
                                href="?edit=<?= e($row[$idColumn]) ?>"
                                class="btn btn-edit">
                                Edit
                            </a>

                            <form method="POST" style="display:inline;">

                                <input type="hidden" name="id"
                                    value="<?= e($row[$idColumn]) ?>">

                                <button
                                    type="submit"
                                    name="action"
                                    value="delete"
                                    class="btn btn-delete"
                                    onclick="return confirm('Are you sure you want to delete this donation?')">
                                    Delete
                                </button>

                            </form>

                            <?php if ($statusColumn): ?>

                                <form method="POST" style="display:inline;">

                                    <input type="hidden" name="id"
                                        value="<?= e($row[$idColumn]) ?>">

                                    <button
                                        type="submit"
                                        name="action"
                                        value="approve"
                                        class="btn btn-approve">
                                        Approve
                                    </button>

                                    <button
                                        type="submit"
                                        name="action"
                                        value="reject"
                                        class="btn btn-reject">
                                        Reject
                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" style="text-align:center;">
                        No donation records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<script>

function searchDonation() {

    let input = document.getElementById("searchDonation");
    let filter = input.value.toLowerCase();

    let rows = document.querySelectorAll(
        "#donationTable tbody tr"
    );

    rows.forEach(row => {

        row.style.display =
            row.textContent.toLowerCase().includes(filter)
            ? ""
            : "none";

    });

}

</script>

</body>
</html>
