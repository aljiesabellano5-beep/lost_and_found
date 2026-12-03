<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM lost_items WHERE item_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    flash('Item not found.');
    redirect('items.php');
}

$page_title = 'View Lost Item';
$active = 'items';
include 'header.php';
?>
<div class="page-top"><h2>View Lost Item</h2></div>

<table class="details">
    <tr><td>Item ID</td><td><?php echo $item['item_id']; ?></td></tr>
    <tr><td>Item Name</td><td><?php echo e($item['item_name']); ?></td></tr>
    <tr><td>Description</td><td><?php echo nl2br(e($item['description'])); ?></td></tr>
    <tr><td>Category</td><td><?php echo e($item['category']); ?></td></tr>
    <tr><td>Location Lost</td><td><?php echo e($item['location_lost']); ?></td></tr>
    <tr><td>Date Lost</td><td><?php echo e($item['date_lost']); ?></td></tr>
    <tr><td>Status</td><td><?php echo e($item['status']); ?></td></tr>
</table>

<p>
    <a class="btn" href="item_form.php?id=<?php echo $item['item_id']; ?>">Edit</a>
    <a class="btn btn-gray" href="items.php">Back</a>
</p>
<?php include 'footer.php'; ?>
