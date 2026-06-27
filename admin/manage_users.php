<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('admin');

$users = fetch_all("SELECT id, username, role, full_name, email, created_at FROM users ORDER BY role DESC, created_at DESC");
$success_message = $error_message = "";

// Handle user deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user'])) {
    $user_id = escape_string($_POST['user_id']);
    
    // Prevent admin from deleting themselves or the last admin
    $user_to_delete = fetch_one("SELECT role FROM users WHERE id = $user_id");
    if ($user_to_delete['role'] === 'admin' && fetch_one("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")['count'] <= 1) {
        $error_message = "Cannot delete the last remaining Admin account.";
    } elseif ($user_id == $_SESSION['id']) {
        $error_message = "You cannot delete your own account.";
    } else {
        $sql = "DELETE FROM users WHERE id = $user_id";
        if (execute_query($sql)) {
            $success_message = "User deleted successfully.";
            // Re-fetch users
            $users = fetch_all("SELECT id, username, role, full_name, email, created_at FROM users ORDER BY role DESC, created_at DESC");
        } else {
            $error_message = "Error deleting user: " . mysqli_error(get_db_connection());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .table-container {
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .data-table th, .data-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .data-table th {
            background-color: var(--primary-color);
            color: var(--white);
            font-weight: 600;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .data-table tr:hover {
            background-color: #f1f1f1;
        }
        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
            color: var(--white);
        }
        .role-admin { background-color: #dc3545; }
        .role-staff { background-color: #007bff; }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
        <div class="card">
            <h2>👥 User Management</h2>
            <p>Add, edit, or remove staff and admin accounts.</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div style="margin-bottom: 20px;">
                <a href="add_user.php" class="btn btn-accent">Add New User</a>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><span class="role-badge role-<?php echo htmlspecialchars($user['role']); ?>"><?php echo ucfirst(htmlspecialchars($user['role'])); ?></span></td>
                                    <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.9em;">Edit</a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" name="delete_user" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9em; background-color: #dc3545;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center;">No users found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
