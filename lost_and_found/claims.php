<?php
require 'config.php';

$statuses = ['Pending', 'Approved', 'Rejected'];

// Quick status update from the table
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['claim_id'] ?? 0);
    $status = $_POST['claim_status'] ?? '';
    if (in_array($status, $statuses)) {
        $stmt = $conn->prepare("UPDATE claims SET claim_status = ? WHERE claim_id = ?");
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        flash('Claim status updated.');
    }
    redirect('claims.php');
}

$result = $conn->query(
    "SELECT claims.*, lost_items.item_name, users.full_name
     FROM claims
     JOIN lost_items ON claims.item_id = lost_items.item_id
     JOIN users ON claims.user_id = users.user_id
     ORDER BY claims.claim_id DESC"
);

$page_title = 'Claims';
$active = 'claims';
include 'header.php';
?>
<div class="page-top">
    <h2>Claims</h2>
    <a class="btn" href="claim_form.php">+ Submit Claim</a>
</div>

<div class="table-wrap">
<table>
    <tr>
        <th>ID</th><th>Item</th><th>Claimed By</th><th>Claim Date</th><th>Status</th><th>Actions</th>
    </tr>
    <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="6" class="empty">No claims yet.</td></tr>
    <?php endif; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['claim_id']; ?></td>
        <td><?php echo e($row['item_name']); ?></td>
        <td><?php echo e($row['full_name']); ?></td>
        <td><?php echo e($row['claim_date']); ?></td>
        <td>
            <form method="post" class="status-form">
                <input type="hidden" name="claim_id" value="<?php echo $row['claim_id']; ?>">
                <select name="claim_status">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $row['claim_status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-small">Update</button>
            </form>
        </td>
        <td class="actions">
            <a class="btn btn-small btn-gray" href="claim_view.php?id=<?php echo $row['claim_id']; ?>">View</a>
            <a class="btn btn-small" href="claim_form.php?id=<?php echo $row['claim_id']; ?>">Edit</a>
            <form method="post" action="claim_delete.php" onsubmit="return confirm('Delete this claim?');">
                <input type="hidden" name="id" value="<?php echo $row['claim_id']; ?>">
                <button type="submit" class="btn btn-small btn-red">Delete</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
<?php include 'footer.php'; ?>
