<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('admin');

$settings_list = fetch_all("SELECT setting_key, setting_value FROM settings");
$settings = array_column($settings_list, 'setting_value', 'setting_key');

$success_message = $error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $airport_name = escape_string($_POST['airport_name']);
    $primary_color = escape_string($_POST['primary_color']);
    $accent_color = escape_string($_POST['accent_color']);

    $updates = [
        'airport_name' => $airport_name,
        'primary_color' => $primary_color,
        'accent_color' => $accent_color
    ];

    $all_success = true;
    foreach ($updates as $key => $value) {
        $sql = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')
                ON DUPLICATE KEY UPDATE setting_value = '$value'";
        if (!execute_query($sql)) {
            $all_success = false;
            $error_message = "Error updating setting '$key': " . mysqli_error(get_db_connection());
            break;
        }
    }

    if ($all_success) {
        $success_message = "System settings updated successfully. You may need to refresh the page to see color changes.";
        // Re-fetch settings
        $settings_list = fetch_all("SELECT setting_key, setting_value FROM settings");
        $settings = array_column($settings_list, 'setting_value', 'setting_key');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2>⚙️ System Settings</h2>
            <p>Manage core system configurations.</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                
                <h3>General Settings</h3>
                <div class="form-group">
                    <label for="airport_name">Airport Name</label>
                    <input type="text" name="airport_name" id="airport_name" value="<?php echo htmlspecialchars($settings['airport_name'] ?? 'International Airport'); ?>" required>
                </div>

                <h3>Design Settings</h3>
                <div class="form-group">
                    <label for="primary_color">Primary Color (Airport Blue)</label>
                    <input type="color" name="primary_color" id="primary_color" value="<?php echo htmlspecialchars($settings['primary_color'] ?? '#0052cc'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="accent_color">Accent Color (Golden Highlight)</label>
                    <input type="color" name="accent_color" id="accent_color" value="<?php echo htmlspecialchars($settings['accent_color'] ?? '#ffb400'); ?>" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
