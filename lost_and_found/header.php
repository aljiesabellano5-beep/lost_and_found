<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?> - Lost and Found</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <div class="sidebar">
        <h1>Lost &amp; Found</h1>
        <a href="index.php"  class="<?php echo $active === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
        <a href="users.php"  class="<?php echo $active === 'users' ? 'active' : ''; ?>">Users</a>
        <a href="items.php"  class="<?php echo $active === 'items' ? 'active' : ''; ?>">Lost Items</a>
        <a href="claims.php" class="<?php echo $active === 'claims' ? 'active' : ''; ?>">Claims</a>
    </div>
    <div class="content">
        <?php if (!empty($_SESSION['msg'])): ?>
            <div class="message"><?php echo e($_SESSION['msg']); ?></div>
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>
