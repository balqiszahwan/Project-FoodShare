<?php
require_once __DIR__ . '/../../includes/helpers.php';
$donations = $_SESSION['foodshare_donations'];
?>
<!DOCTYPE html>
<html lang="en">
    <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Food Donations | FoodShare</title>
    <link rel="stylesheet" href="../../css/staff-dashboard.css">
    <style>
    .page{padding:30px}
    .content-card{background:#fff;padding:25px;border-radius:12px}
    .top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}
    .btn{display:inline-block;background:#276749;color:#fff;padding:11px 16px;border-radius:6px;text-decoration:none;border:0;cursor:pointer}
    .table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:700px}th,
    td{text-align:left;padding:14px;border-bottom:1px solid #e5e7eb}
    th{background:#eef4ef;color:#315c45}
    .status{padding:5px 10px;border-radius:20px;font-size:12px;background:#e2f5e9;color:#218348}
    .actions a{margin-right:8px;color:#276749}
    </style>
    </head>
    <body>
        <div class="dashboard-container">
            <aside class="sidebar">
                <div class="logo">
                    <h2>FoodShare</h2>
                    <p>Food Surplus Sharing System</p>
                </div>
                <div class="sidebar-label">ADMIN PORTAL</div>
                <nav class="navigation">
                    <a class="nav-link" href="../administration/dashboard.php">Dashboard</a>
                    <a class="nav-link" href="../administration/manage_users.php">Manage Users</a>
                    <a class="nav-link active" href="donation.php">Manage Donations</a>
                    <a class="nav-link" href="../request/requests.php">Manage Requests</a>
                    <a class="nav-link" href="../reports/reports.php">Reports</a>
                </nav>
                <div class="sidebar-bottom">
                    <a class="logout" href="../authentication/logout.php">↪ Log out</a>
                </div>
            </aside><main class="main-content">
                <div class="page">
                    <div class="top">
                        <div>
                            <h1>Food Donations</h1>
                            <p>Manage and monitor food donations through FoodShare.</p>
                        </div>
                        <a class="btn" href="add_donation.php">+ Add Donation</a>
                    </div><section class="content-card">
                        <h2>Donation List</h2>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Food Name</th>
                                        <th>Quantity</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr></thead>
                                    <tbody><?php if($donations): foreach($donations as $d): ?><tr>
                                        <td><?= (int)$d['id'] ?></td>
                                        <td><?=e($d['food_name'])?></td>
                                        <td><?=e($d['quantity'].' '.$d['unit'])?></td>
                                        <td><?=e($d['category'])?></td><td><?=e($d['date'])?>
                                    </td>
                                    <td>
                                        <span class="status"><?=e($d['status'])?>
                                    </span></td>
                                    <td class="actions">
                                        <a href="view_donation.php?id=<?=(int)$d['id']?>">View</a>
                                        <a href="edit_donation.php?id=<?=(int)$d['id']?>">Edit</a>
                                        <a href="delete_donation.php?id=<?=(int)$d['id']?>">Delete</a>
                                    </td></tr><?php endforeach; else: ?><tr>
                                        <td colspan="7">No donations found.</td>
                                    </tr>
                                    <?php endif; 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </div>
        <?php require __DIR__.'/../../includes/flash_message.php';
        ?>
    </body>
    </html>
