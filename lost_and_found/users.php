<?php
require 'config.php';

$result = $conn->query("SELECT * FROM users ORDER BY user_id DESC");

$page_title = 'Users';
$active = 'users';
include 'header.php';
?>
<div class="page-top">
    <h2>Users</h2>
    <a class="btn" href="user_form.php">+ Add User</a>
</div>

<div class="table-wrap">
<table>
    <tr>
        <th>ID</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Type</th><th>Actions</th>
    </tr>
    <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="6" class="empty">No users yet.</td></tr>
    <?php endif; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo e($row['full_name']); ?></td>
        <td><?php echo e($row['email']); ?></td>
        <td><?php echo e($row['phone_number']); ?></td>
        <td><?php echo e($row['user_type']); ?></td>
        <td class="actions">
            <a class="btn btn-small btn-gray" href="user_view.php?id=<?php echo $row['user_id']; ?>">View</a>
            <a class="btn btn-small" href="user_form.php?id=<?php echo $row['user_id']; ?>">Edit</a>
            <form method="post" action="user_delete.php" onsubmit="return confirm('Delete this user? Their claims will also be deleted.');">
                <input type="hidden" name="id" value="<?php echo $row['user_id']; ?>">
                <button type="submit" class="btn btn-small btn-red">Delete</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
<?php include 'footer.php'; ?>
