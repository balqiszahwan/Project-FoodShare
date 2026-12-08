
<?php
// DATABASE CONNECTION
require_once __DIR__ . '/../../config/database.php';

// Detect database connection variable
$db = null;

foreach (['conn', 'con', 'connection', 'mysqli'] as $var) {
    if (isset($$var) && $$var instanceof mysqli) {
        $db = $$var;
        break;
    }
}

if (!$db) {
    die("Database connection not found. Please check config/database.php");
}

// TABLE SETTINGS
$table = "donations";

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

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

// GET TABLE COLUMNS
$columnResult = mysqli_query($db, "SHOW COLUMNS FROM `$table`");

if (!$columnResult) {
    die("Cannot find donations table: " . mysqli_error($db));
}

$columns = [];

while ($column = mysqli_fetch_assoc($columnResult)) {
    $columns[] = $column['Field'];
}

$idColumn = findColumn($columns, ['donation_id', 'id']);
$statusColumn = findColumn($columns, ['status', 'donation_status']);

if (!$idColumn) {
    die("Primary key donation_id or id was not found.");
}

// HANDLE ACTIONS
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0) {

        // APPROVE / REJECT
        if ($action === 'approve' || $action === 'reject') {

            if ($statusColumn) {
                $status = ($action === 'approve') ? 'Approved' : 'Rejected';

                $stmt = mysqli_prepare(
                    $db,
                    "UPDATE `$table` SET `$statusColumn` = ? WHERE `$idColumn` = ?"
                );

                mysqli_stmt_bind_param($stmt, "si", $status, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $message = "Donation status updated successfully.";
            }
        }

        // DELETE
        elseif ($action === 'delete') {

            $stmt = mysqli_prepare(
                $db,
                "DELETE FROM `$table` WHERE `$idColumn` = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $message = "Donation deleted successfully.";
        }

        // UPDATE
        elseif ($action === 'update') {

            $editableColumns = [
                'donor_name',
                'category',
                'quantity',
                'expiry_date',
                'description',
                'status'
            ];

            $updates = [];
            $values = [];
            $types = '';

            foreach ($editableColumns as $field) {
                $actualColumn = findColumn($columns, [$field]);

                if ($actualColumn && isset($_POST[$field])) {
                    $updates[] = "`$actualColumn` = ?";
                    $values[] = $_POST[$field];
                    $types .= 's';
                }
            }

            if (!empty($updates)) {
                $sql = "UPDATE `$table` SET " .
                       implode(', ', $updates) .
                       " WHERE `$idColumn` = ?";

                $values[] = $id;
                $types .= 'i';

                $stmt = mysqli_prepare($db, $sql);
                mysqli_stmt_bind_param($stmt, $types, ...$values);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $message = "Donation updated successfully.";
            }
        }
    }
}

// GET EDIT RECORD
$editRecord = null;

if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = mysqli_prepare(
        $db,
        "SELECT * FROM `$table` WHERE `$idColumn` = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);

    $editRecord = mysqli_fetch_assoc(
        mysqli_stmt_get_result($stmt)
    );

    mysqli_stmt_close($stmt);
}

// GET DONATION RECORDS
$result = mysqli_query(
    $db,
    "SELECT * FROM `$table` ORDER BY `$idColumn` DESC"
);

if (!$result) {
    die("Query error: " . mysqli_error($db));
}

$donations = [];

while ($row = mysqli_fetch_assoc($result)) {
    $donations[] = $row;
}

// COLUMN MAPPING
$donorColumn = findColumn($columns, ['donor_name', 'name']);
$categoryColumn = findColumn($columns, ['category', 'category_name']);
$quantityColumn = findColumn($columns, ['quantity', 'donation_quantity']);
$expiryColumn = findColumn($columns, ['expiry_date', 'expiration_date']);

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
    margin: 0;
    font-size: 26px;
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
    padding: 7px 10px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    font-size: 13px;
    margin: 2px;
}

.btn-edit {
    background: #ffc107;
    color: #222;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-approve {
    background: #198754;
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

.edit-form input {
    display: block;
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

</style>
</head>

<body>

<div class="manage-container">

    <div class="manage-header">

        <h2>Manage Donation</h2>

        <a href="donation.php" class="btn btn-approve">
            + Add Donation
        </a>

    </div>

    <?php if ($message): ?>
        <div class="message">
            <?= e($message) ?>
        </div>
    <?php endif; ?>


    <!-- EDIT DONATION -->

    <?php if ($editRecord): ?>

        <div class="edit-form">

            <h3>Edit Donation</h3>

            <form method="POST">

                <input type="hidden" name="id"
                value="<?= e($editRecord[$idColumn]) ?>">

                <input type="hidden" name="action" value="update">

                <?php
                $editFields = [
                    'donor_name' => 'Donor Name',
                    'category' => 'Category',
                    'quantity' => 'Quantity',
                    'expiry_date' => 'Expiry Date',
                    'description' => 'Description'
                ];

                foreach ($editFields as $field => $label):

                    $actualColumn = findColumn($columns, [$field]);

                    if ($actualColumn):
                ?>

                    <label><?= e($label) ?></label>

                    <input
                        type="<?= $field === 'expiry_date' ? 'date' : 'text' ?>"
                        name="<?= e($field) ?>"
                        value="<?= e($editRecord[$actualColumn]) ?>"
                    >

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

            <?php if (count($donations) > 0): ?>

                <?php foreach ($donations as $row): ?>

                    <tr>

                        <td><?= e($row[$idColumn]) ?></td>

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

                        <td>
                            <?= e($statusColumn ? $row[$statusColumn] : '-') ?>
                        </td>

                        <td>

                            <a class="btn btn-edit"
                               href="?edit=<?= e($row[$idColumn]) ?>">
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
