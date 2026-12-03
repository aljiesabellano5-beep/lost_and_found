<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare(
    "SELECT claims.*, lost_items.item_name, users.full_name
     FROM claims
     JOIN lost_items ON claims.item_id = lost_items.item_id
     JOIN users ON claims.user_id = users.user_id
     WHERE claims.claim_id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$claim = $stmt->get_result()->fetch_assoc();

if (!$claim) {
    flash('Claim not found.');
    redirect('claims.php');
}

$page_title = 'View Claim';
$active = 'claims';
include 'header.php';
?>
<div class="page-top"><h2>View Claim</h2></div>

<table class="details">
    <tr><td>Claim ID</td><td><?php echo $claim['claim_id']; ?></td></tr>
    <tr><td>Item</td><td><?php echo e($claim['item_name']); ?></td></tr>
    <tr><td>Claimed By</td><td><?php echo e($claim['full_name']); ?></td></tr>
    <tr><td>Claim Date</td><td><?php echo e($claim['claim_date']); ?></td></tr>
    <tr><td>Claim Description</td><td><?php echo nl2br(e($claim['claim_description'])); ?></td></tr>
    <tr><td>Claim Status</td><td><?php echo e($claim['claim_status']); ?></td></tr>
</table>

<p>
    <a class="btn" href="claim_form.php?id=<?php echo $claim['claim_id']; ?>">Edit</a>
    <a class="btn btn-gray" href="claims.php">Back</a>
</p>
<?php include 'footer.php'; ?>
