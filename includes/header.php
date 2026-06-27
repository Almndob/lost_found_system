<?php
// This file assumes config.php, db.php, and auth.php are included in the calling file
$is_logged_in = is_logged_in();
$role = $is_logged_in ? $_SESSION['role'] : null;
?>
<header>
    <div class="container">
        <a href="<?php echo BASE_URL; ?>" class="logo"><?php echo SITE_TITLE; ?></a>
        <nav>
            <a href="<?php echo BASE_URL; ?>index.php">Home</a>
            <a href="<?php echo BASE_URL; ?>search.php">Search Lost Items</a>
            <a href="<?php echo BASE_URL; ?>report_lost.php">Report Lost Item</a>
            <a href="<?php echo BASE_URL; ?>track.php">Track Request</a>
            
            <?php if ($is_logged_in): ?>
                <?php if ($role === 'staff' || $role === 'admin'): ?>
                    <a href="<?php echo BASE_URL; ?>staff/report_found.php">Report Found Item</a>
                <?php endif; ?>
                <?php if ($role === 'admin'): ?>
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php">Dashboard</a>
                <?php elseif ($role === 'staff'): ?>
                    <a href="<?php echo BASE_URL; ?>staff/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-primary">Logout (<?php echo ucfirst($role); ?>)</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-primary">Staff Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
