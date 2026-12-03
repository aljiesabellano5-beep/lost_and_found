<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    flash('User not found.');
    redirect('users.php');
}

$page_title = 'View User';
$active = 'users';
include 'header.php';
?>
<div class="page-top"><h2>View User</h2></div>

<table class="details">
    <tr><td>User ID</td><td><?php echo $user['user_id']; ?></td></tr>
    <tr><td>Full Name</td><td><?php echo e($user['full_name']); ?></td></tr>
    <tr><td>Email</td><td><?php echo e($user['email']); ?></td></tr>
    <tr><td>Phone Number</td><td><?php echo e($user['phone_number']); ?></td></tr>
    <tr><td>User Type</td><td><?php echo e($user['user_type']); ?></td></tr>
</table>

<p>
    <a class="btn" href="user_form.php?id=<?php echo $user['user_id']; ?>">Edit</a>
    <a class="btn btn-gray" href="users.php">Back</a>
</p>
<?php include 'footer.php'; ?>
