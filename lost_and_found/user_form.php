<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_types = ['Student', 'Staff', 'Visitor'];
$errors = [];
$user = ['full_name' => '', 'email' => '', 'phone_number' => '', 'user_type' => 'Student'];

// Editing: load the existing record
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('User not found.');
        redirect('users.php');
    }
    $user = $row;
}

// Form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user['full_name']    = trim($_POST['full_name'] ?? '');
    $user['email']        = trim($_POST['email'] ?? '');
    $user['phone_number'] = trim($_POST['phone_number'] ?? '');
    $user['user_type']    = $_POST['user_type'] ?? '';

    if ($user['full_name'] === '') $errors[] = 'Full name is required.';
    if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if ($user['phone_number'] === '') $errors[] = 'Phone number is required.';
    if (!in_array($user['user_type'], $user_types)) $errors[] = 'Please select a user type.';

    if (!$errors) {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone_number=?, user_type=? WHERE user_id=?");
            $stmt->bind_param('ssssi', $user['full_name'], $user['email'], $user['phone_number'], $user['user_type'], $id);
            $stmt->execute();
            flash('User updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone_number, user_type) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $user['full_name'], $user['email'], $user['phone_number'], $user['user_type']);
            $stmt->execute();
            flash('User added.');
        }
        redirect('users.php');
    }
}

$page_title = $id > 0 ? 'Edit User' : 'Add User';
$active = 'users';
include 'header.php';
?>
<div class="page-top"><h2><?php echo $page_title; ?></h2></div>

<?php if ($errors): ?>
    <div class="error"><ul><?php foreach ($errors as $err) echo '<li>' . e($err) . '</li>'; ?></ul></div>
<?php endif; ?>

<form method="post" class="box">
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?php echo e($user['full_name']); ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?php echo e($user['email']); ?>">

    <label>Phone Number</label>
    <input type="text" name="phone_number" value="<?php echo e($user['phone_number']); ?>">

    <label>User Type</label>
    <select name="user_type">
        <?php foreach ($user_types as $t): ?>
            <option value="<?php echo $t; ?>" <?php echo $user['user_type'] === $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
        <?php endforeach; ?>
    </select>

    <div class="form-buttons">
        <button type="submit" class="btn">Save</button>
        <a class="btn btn-gray" href="users.php">Cancel</a>
    </div>
</form>
<?php include 'footer.php'; ?>
