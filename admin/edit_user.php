<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('admin');

$user_id = $_GET['id'] ?? null;
if (!$user_id || !is_numeric($user_id)) {
    header("location: manage_users.php");
    exit;
}

$user = fetch_one("SELECT id, username, role, full_name, email FROM users WHERE id = $user_id");
if (!$user) {
    header("location: manage_users.php?error=notfound");
    exit;
}

$username = $user['username'];
$full_name = $user['full_name'];
$email = $user['email'];
$role = $user['role'];

$username_err = $full_name_err = $email_err = $role_err = $password_err = "";
$success_message = $error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate inputs
    if (empty(trim($_POST["full_name"]))) { $full_name_err = "Please enter full name."; } else { $full_name = trim($_POST["full_name"]); }
    if (empty(trim($_POST["email"]))) { $email_err = "Please enter an email."; } else { $email = trim($_POST["email"]); }
    if (empty(trim($_POST["role"])) || !in_array($_POST["role"], ['admin', 'staff'])) { $role_err = "Please select a valid role."; } else { $role = trim($_POST["role"]); }
    $password = trim($_POST["password"] ?? '');

    // Check if the user is trying to change the role of the last admin
    if ($user['role'] === 'admin' && $role !== 'admin') {
        if (fetch_one("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")['count'] <= 1) {
            $role_err = "Cannot change the role of the last remaining Admin account.";
        }
    }

    // Process if no errors
    if (empty($full_name_err) && empty($email_err) && empty($role_err) && empty($password_err)) {
        $sql = "UPDATE users SET full_name = '" . escape_string($full_name) . "', email = '" . escape_string($email) . "', role = '" . escape_string($role) . "'";
        
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ", password = '$hashed_password'";
        }
        
        $sql .= " WHERE id = $user_id";
        
        if (execute_query($sql)) {
            $success_message = "User updated successfully!";
            // Re-fetch user data in case role was changed
            $user = fetch_one("SELECT id, username, role, full_name, email FROM users WHERE id = $user_id");
            $role = $user['role']; // Update local variable
        } else {
            $error_message = "Error updating user: " . mysqli_error(get_db_connection());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .help-block {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2>✏️ Edit User: <?php echo htmlspecialchars($user['username']); ?></h2>
            <p>Update user details and role.</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $user_id; ?>" method="post">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                    <span class="help-block"><?php echo $full_name_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    <span class="help-block"><?php echo $email_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" required>
                        <option value="staff" <?php echo $role == 'staff' ? 'selected' : ''; ?>>Staff</option>
                        <option value="admin" <?php echo $role == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <span class="help-block"><?php echo $role_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="password">New Password (Leave blank to keep current)</label>
                    <input type="password" name="password" id="password">
                    <span class="help-block"><?php echo $password_err; ?></span>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update User</button>
                    <a href="manage_users.php" class="btn btn-accent" style="margin-left: 10px;">Cancel</a>
                </div>
            </form>
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
