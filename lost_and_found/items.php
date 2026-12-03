<?php
require 'config.php';

$statuses = ['Lost', 'Found', 'Claimed'];

// Quick status update from the table
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['item_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (in_array($status, $statuses)) {
        $stmt = $conn->prepare("UPDATE lost_items SET status = ? WHERE item_id = ?");
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        flash('Item status updated.');
    }
    redirect('items.php');
}

$result = $conn->query("SELECT * FROM lost_items ORDER BY item_id DESC");

$page_title = 'Lost Items';
$active = 'items';
include 'header.php';
?>
<div class="page-top">
    <h2>Lost Items</h2>
    <a class="btn" href="item_form.php">+ Add Lost Item</a>
</div>

<div class="table-wrap">
<table>
    <tr>
        <th>ID</th><th>Item Name</th><th>Category</th><th>Location Lost</th><th>Date Lost</th><th>Status</th><th>Actions</th>
    </tr>
    <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="7" class="empty">No lost items yet.</td></tr>
    <?php endif; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['item_id']; ?></td>
        <td><?php echo e($row['item_name']); ?></td>
        <td><?php echo e($row['category']); ?></td>
        <td><?php echo e($row['location_lost']); ?></td>
        <td><?php echo e($row['date_lost']); ?></td>
        <td>
            <form method="post" class="status-form">
                <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
                <select name="status">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $row['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-small">Update</button>
            </form>
        </td>
        <td class="actions">
            <a class="btn btn-small btn-gray" href="item_view.php?id=<?php echo $row['item_id']; ?>">View</a>
            <a class="btn btn-small" href="item_form.php?id=<?php echo $row['item_id']; ?>">Edit</a>
            <form method="post" action="item_delete.php" onsubmit="return confirm('Delete this item? Its claims will also be deleted.');">
                <input type="hidden" name="id" value="<?php echo $row['item_id']; ?>">
                <button type="submit" class="btn btn-small btn-red">Delete</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
<?php include 'footer.php'; ?>
