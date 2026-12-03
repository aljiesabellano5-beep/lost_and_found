<?php
require 'config.php';

$total_users  = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_items  = $conn->query("SELECT COUNT(*) AS total FROM lost_items")->fetch_assoc()['total'];
$total_claims = $conn->query("SELECT COUNT(*) AS total FROM claims")->fetch_assoc()['total'];

$page_title = 'Dashboard';
$active = 'dashboard';
include 'header.php';
?>
<h2>Dashboard</h2>

<div class="cards">
    <div class="card">
        <p>Total Users</p>
        <div class="number"><?php echo $total_users; ?></div>
    </div>
    <div class="card">
        <p>Total Lost Items</p>
        <div class="number"><?php echo $total_items; ?></div>
    </div>
    <div class="card">
        <p>Total Claims</p>
        <div class="number"><?php echo $total_claims; ?></div>
    </div>
</div>
<?php include 'footer.php'; ?>
