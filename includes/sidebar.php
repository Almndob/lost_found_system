<?php
// This file assumes config.php, db.php, and auth.php are included in the calling file
$role = $_SESSION['role'] ?? 'guest';

$admin_links = [
    ['url' => 'dashboard.php', 'icon' => '🏠', 'label' => 'Dashboard'],
    ['url' => 'manage_users.php', 'icon' => '👥', 'label' => 'Manage Users'],
    ['url' => 'manage_lost.php', 'icon' => '💼', 'label' => 'Manage Lost Items'],
    ['url' => 'manage_found.php', 'icon' => '📦', 'label' => 'Manage Found Items'],
    ['url' => 'reports.php', 'icon' => '📊', 'label' => 'Reports & Analytics'],
    ['url' => 'settings.php', 'icon' => '⚙️', 'label' => 'System Settings'],
];

$staff_links = [
    ['url' => 'dashboard.php', 'icon' => '🏠', 'label' => 'Dashboard'],
    ['url' => 'report_found.php', 'icon' => '➕', 'label' => 'Report Found Item'],
    ['url' => 'manage_lost.php', 'icon' => '💼', 'label' => 'Manage Lost Items'],
    ['url' => 'manage_found.php', 'icon' => '📦', 'label' => 'Manage Found Items'],
];

$links = ($role === 'admin') ? $admin_links : $staff_links;
$base_path = ($role === 'admin') ? '../admin/' : '../staff/';
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <h3><?php echo ucfirst($role); ?> Panel</h3>
        <p><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></p>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <?php foreach ($links as $link): ?>
                <?php 
                    $full_url = $base_path . $link['url'];
                    $is_active = (basename($_SERVER['PHP_SELF']) == $link['url']);
                ?>
                <li class="<?php echo $is_active ? 'active' : ''; ?>">
                    <a href="<?php echo $link['url']; ?>">
                        <span class="icon"><?php echo $link['icon']; ?></span>
                        <span class="label"><?php echo $link['label']; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-block btn-accent">Logout</a>
    </div>
</aside>
