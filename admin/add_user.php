<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('admin');

$username = $full_name = $email = $role = $password = "";
$username_err = $full_name_err = $email_err = $role_err = $password_err = "";
$success_message = $error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate inputs
    if (empty(trim($_POST["username"]))) { $username_err = "Please enter a username."; } else { $username = trim($_POST["username"]); }
    if (empty(trim($_POST["full_name"]))) { $full_name_err = "Please enter full name."; } else { $full_name = trim($_POST["full_name"]); }
    if (empty(trim($_POST["email"]))) { $email_err = "Please enter an email."; } else { $email = trim($_POST["email"]); }
    if (empty(trim($_POST["role"])) || !in_array($_POST["role"], ['admin', 'staff'])) { $role_err = "Please select a valid role."; } else { $role = trim($_POST["role"]); }
    if (empty(trim($_POST["password"]))) { $password_err = "Please enter a password."; } else { $password = trim($_POST["password"]); }

    // Check for existing username
    if (empty($username_err)) {
        $check_user = fetch_one("SELECT id FROM users WHERE username = '" . escape_string($username) . "'");
        if ($check_user) {
            $username_err = "This username is already taken.";
        }
    }

    // Process if no errors
    if (empty($username_err) && empty($full_name_err) && empty($email_err) && empty($role_err) && empty($password_err)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, role, full_name, email) VALUES ('" . escape_string($username) . "', '$hashed_password', '" . escape_string($role) . "', '" . escape_string($full_name) . "', '" . escape_string($email) . "')";
        
        if (execute_query($sql)) {
            $success_message = "User added successfully!";
            // Clear form
            $username = $full_name = $email = $role = $password = "";
        } else {
            $error_message = "Error adding user: " . mysqli_error(get_db_connection());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User - <?php echo SITE_TITLE; ?></title>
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
            <h2>➕ Add New User</h2>
            <p>Create a new Staff or Admin account.</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                    <span class="help-block"><?php echo $full_name_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>
                    <span class="help-block"><?php echo $username_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    <span class="help-block"><?php echo $email_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" required>
                        <option value="">Select Role</option>
                        <option value="staff" <?php echo $role == 'staff' ? 'selected' : ''; ?>>Staff</option>
                        <option value="admin" <?php echo $role == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <span class="help-block"><?php echo $role_err; ?></span>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                    <span class="help-block"><?php echo $password_err; ?></span>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Add User</button>
                    <a href="manage_users.php" class="btn btn-accent" style="margin-left: 10px;">Cancel</a>
                </div>
            </form>
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
