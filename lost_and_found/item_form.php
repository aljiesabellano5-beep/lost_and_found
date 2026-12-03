<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$categories = ['Electronics', 'Wallet', 'Bag', 'Clothing', 'Documents', 'Keys', 'Jewelry', 'Other'];
$statuses = ['Lost', 'Found', 'Claimed'];
$errors = [];
$item = [
    'item_name' => '', 'description' => '', 'category' => 'Other',
    'location_lost' => '', 'date_lost' => date('Y-m-d'), 'status' => 'Lost'
];

// Editing: load the existing record
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM lost_items WHERE item_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('Item not found.');
        redirect('items.php');
    }
    $item = $row;
}

// Form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['item_name']     = trim($_POST['item_name'] ?? '');
    $item['description']   = trim($_POST['description'] ?? '');
    $item['category']      = $_POST['category'] ?? '';
    $item['location_lost'] = trim($_POST['location_lost'] ?? '');
    $item['date_lost']     = $_POST['date_lost'] ?? '';
    $item['status']        = $_POST['status'] ?? '';

    if ($item['item_name'] === '') $errors[] = 'Item name is required.';
    if (!in_array($item['category'], $categories)) $errors[] = 'Please select a category.';
    if ($item['location_lost'] === '') $errors[] = 'Location is required.';
    if ($item['date_lost'] === '') $errors[] = 'Date is required.';
    if (!in_array($item['status'], $statuses)) $errors[] = 'Please select a status.';

    if (!$errors) {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE lost_items SET item_name=?, description=?, category=?, location_lost=?, date_lost=?, status=? WHERE item_id=?");
            $stmt->bind_param('ssssssi', $item['item_name'], $item['description'], $item['category'], $item['location_lost'], $item['date_lost'], $item['status'], $id);
            $stmt->execute();
            flash('Item updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO lost_items (item_name, description, category, location_lost, date_lost, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssss', $item['item_name'], $item['description'], $item['category'], $item['location_lost'], $item['date_lost'], $item['status']);
            $stmt->execute();
            flash('Item added.');
        }
        redirect('items.php');
    }
}

$page_title = $id > 0 ? 'Edit Lost Item' : 'Add Lost Item';
$active = 'items';
include 'header.php';
?>
<div class="page-top"><h2><?php echo $page_title; ?></h2></div>

<?php if ($errors): ?>
    <div class="error"><ul><?php foreach ($errors as $err) echo '<li>' . e($err) . '</li>'; ?></ul></div>
<?php endif; ?>

<form method="post" class="box">
    <label>Item Name</label>
    <input type="text" name="item_name" value="<?php echo e($item['item_name']); ?>">

    <label>Description</label>
    <textarea name="description"><?php echo e($item['description']); ?></textarea>

    <label>Category</label>
    <select name="category">
        <?php foreach ($categories as $c): ?>
            <option value="<?php echo $c; ?>" <?php echo $item['category'] === $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
        <?php endforeach; ?>
    </select>

    <label>Location Lost</label>
    <input type="text" name="location_lost" value="<?php echo e($item['location_lost']); ?>">

    <label>Date Lost</label>
    <input type="date" name="date_lost" value="<?php echo e($item['date_lost']); ?>">

    <label>Status</label>
    <select name="status">
        <?php foreach ($statuses as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $item['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
        <?php endforeach; ?>
    </select>

    <div class="form-buttons">
        <button type="submit" class="btn">Save</button>
        <a class="btn btn-gray" href="items.php">Cancel</a>
    </div>
</form>
<?php include 'footer.php'; ?>
