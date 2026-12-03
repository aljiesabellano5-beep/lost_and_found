<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$statuses = ['Pending', 'Approved', 'Rejected'];
$errors = [];
$claim = [
    'item_id' => '', 'user_id' => '', 'claim_date' => date('Y-m-d'),
    'claim_description' => '', 'claim_status' => 'Pending'
];

// Lists for the dropdowns
$items = $conn->query("SELECT item_id, item_name FROM lost_items ORDER BY item_name");
$users = $conn->query("SELECT user_id, full_name FROM users ORDER BY full_name");
$has_data = $items->num_rows > 0 && $users->num_rows > 0;

// Editing: load the existing record
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM claims WHERE claim_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('Claim not found.');
        redirect('claims.php');
    }
    $claim = $row;
}

// Form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $claim['item_id']           = (int)($_POST['item_id'] ?? 0);
    $claim['user_id']           = (int)($_POST['user_id'] ?? 0);
    $claim['claim_date']        = $_POST['claim_date'] ?? '';
    $claim['claim_description'] = trim($_POST['claim_description'] ?? '');
    $claim['claim_status']      = $_POST['claim_status'] ?? '';

    if ($claim['item_id'] <= 0) $errors[] = 'Please select an item.';
    if ($claim['user_id'] <= 0) $errors[] = 'Please select a user.';
    if ($claim['claim_date'] === '') $errors[] = 'Claim date is required.';
    if ($claim['claim_description'] === '') $errors[] = 'Claim description is required.';
    if (!in_array($claim['claim_status'], $statuses)) $errors[] = 'Please select a status.';

    if (!$errors) {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE claims SET item_id=?, user_id=?, claim_date=?, claim_description=?, claim_status=? WHERE claim_id=?");
            $stmt->bind_param('iisssi', $claim['item_id'], $claim['user_id'], $claim['claim_date'], $claim['claim_description'], $claim['claim_status'], $id);
            $stmt->execute();
            flash('Claim updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO claims (item_id, user_id, claim_date, claim_description, claim_status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('iisss', $claim['item_id'], $claim['user_id'], $claim['claim_date'], $claim['claim_description'], $claim['claim_status']);
            $stmt->execute();
            flash('Claim submitted.');
        }
        redirect('claims.php');
    }
}

$page_title = $id > 0 ? 'Edit Claim' : 'Submit Claim';
$active = 'claims';
include 'header.php';
?>
<div class="page-top"><h2><?php echo $page_title; ?></h2></div>

<?php if (!$has_data): ?>
    <div class="error">You need at least one user and one lost item before submitting a claim.</div>
    <a class="btn btn-gray" href="claims.php">Back</a>
<?php else: ?>

<?php if ($errors): ?>
    <div class="error"><ul><?php foreach ($errors as $err) echo '<li>' . e($err) . '</li>'; ?></ul></div>
<?php endif; ?>

<form method="post" class="box">
    <label>Item</label>
    <select name="item_id">
        <option value="">-- Select item --</option>
        <?php while ($i = $items->fetch_assoc()): ?>
            <option value="<?php echo $i['item_id']; ?>" <?php echo (int)$claim['item_id'] === (int)$i['item_id'] ? 'selected' : ''; ?>>
                <?php echo e($i['item_name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Claimed By</label>
    <select name="user_id">
        <option value="">-- Select user --</option>
        <?php while ($u = $users->fetch_assoc()): ?>
            <option value="<?php echo $u['user_id']; ?>" <?php echo (int)$claim['user_id'] === (int)$u['user_id'] ? 'selected' : ''; ?>>
                <?php echo e($u['full_name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Claim Date</label>
    <input type="date" name="claim_date" value="<?php echo e($claim['claim_date']); ?>">

    <label>Claim Description</label>
    <textarea name="claim_description"><?php echo e($claim['claim_description']); ?></textarea>

    <label>Claim Status</label>
    <select name="claim_status">
        <?php foreach ($statuses as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $claim['claim_status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
        <?php endforeach; ?>
    </select>

    <div class="form-buttons">
        <button type="submit" class="btn">Save</button>
        <a class="btn btn-gray" href="claims.php">Cancel</a>
    </div>
</form>
<?php endif; ?>
<?php include 'footer.php'; ?>
