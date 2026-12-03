<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM lost_items WHERE item_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('Item deleted.');
}
redirect('items.php');
