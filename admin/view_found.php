<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

//require_role('staff');

$found_item = null;
$item_id = $_GET['id'] ?? null;
$success_message = $error_message = "";

if (!$item_id || !is_numeric($item_id)) {
    header("location: manage_found.php");
    exit;
}

// Fetch item details
$found_item = fetch_one("SELECT f.*, u.full_name as staff_name FROM found_items f LEFT JOIN users u ON f.staff_id = u.id WHERE f.id = $item_id");

if (!$found_item) {
    $error_message = "Found item record not found.";
}

// Handle form submission for status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $new_status = escape_string($_POST['status']);
    
    $sql = "UPDATE found_items SET status = '$new_status' WHERE id = $item_id";
    if (execute_query($sql)) {
        $success_message = "Item status updated successfully to <strong>{$new_status}</strong>.";
        // Re-fetch the item to show updated status
        $found_item = fetch_one("SELECT f.*, u.full_name as staff_name FROM found_items f LEFT JOIN users u ON f.staff_id = u.id WHERE f.id = $item_id");
    } else {
        $error_message = "Error updating status: " . mysqli_error(get_db_connection());
    }
}

// Fetch any existing matches for this found item
$matches = [];
if ($found_item) {
    $matches = fetch_all("SELECT m.*, l.reference_id as lost_ref, l.passenger_name, l.item_type as lost_type FROM matches m JOIN lost_items l ON m.lost_item_id = l.id WHERE m.found_item_id = $item_id");
}

// Function to get status badge class (copied from dashboard)
function get_status_class($status) {
    switch ($status) {
        case 'Pending':
        case 'New':
            return 'status-yellow';
        case 'Under Review':
        case 'Reviewed':
            return 'status-blue';
        case 'Found':
        case 'Matched':
            return 'status-orange';
        case 'Ready for Pickup':
        case 'Delivered':
            return 'status-green';
        case 'Closed':
        case 'Archived':
            return 'status-gray';
        default:
            return 'status-gray';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Found Item - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .report-details {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }
        .item-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: var(--shadow-light);
        }
        .match-section h4 {
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 5px;
            margin-top: 30px;
        }
        .match-card {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            align-items: center;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
            color: var(--white);
        }
        .status-yellow { background-color: #ffc107; color: #333; }
        .status-blue { background-color: #007bff; }
        .status-orange { background-color: #fd7e14; }
        .status-green { background-color: #28a745; }
        .status-gray { background-color: #6c757d; }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
        <div class="card">
            <a href="manage_found.php" class="btn btn-primary" style="margin-bottom: 20px;">&larr; Back to Found Items</a>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($found_item): ?>
                <h2>Found Item Record: <?php echo htmlspecialchars($found_item['reference_id']); ?></h2>
                
                <div class="report-details">
                    <div>
                        <h3>Item Details</h3>
                        <?php if ($found_item['image_path']): ?>
                            <img src="../<?php echo htmlspecialchars($found_item['image_path']); ?>" alt="Item Image" class="item-image">
                        <?php else: ?>
                            <img src="../assets/images/placeholder.png" alt="No Image Provided" class="item-image">
                        <?php endif; ?>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($found_item['item_type']); ?></p>
                        <p><strong>Color:</strong> <?php echo htmlspecialchars($found_item['color'] ?? 'N/A'); ?></p>
                        <p><strong>Date Found:</strong> <?php echo date('Y-m-d', strtotime($found_item['date_found'])); ?></p>
                        <p><strong>Location Found:</strong> <?php echo htmlspecialchars($found_item['location_found']); ?></p>
                        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($found_item['description'])); ?></p>
                        <p><strong>Reported By:</strong> <?php echo htmlspecialchars($found_item['staff_name'] ?? 'N/A'); ?></p>
                        <p><strong>Finder Info:</strong> <?php echo htmlspecialchars($found_item['reporter_name'] ?? 'N/A'); ?> (<?php echo htmlspecialchars($found_item['reporter_contact'] ?? 'N/A'); ?>)</p>
                    </div>
                    
                    <div>
                        <h3>Status & Actions</h3>
                        <p><strong>Current Status:</strong> <span class="status-badge <?php echo get_status_class($found_item['status']); ?>"><?php echo htmlspecialchars($found_item['status']); ?></span></p>
                        <p><strong>Recorded On:</strong> <?php echo date('Y-m-d H:i', strtotime($found_item['created_at'])); ?></p>

                        <hr>

                        <h4>Update Status</h4>
                        <form method="POST" action="view_found.php?id=<?php echo $item_id; ?>">
                            <div class="form-group">
                                <label for="status">Change Status to:</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="New" <?php echo $found_item['status'] == 'New' ? 'selected' : ''; ?>>New</option>
                                    <option value="Reviewed" <?php echo $found_item['status'] == 'Reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                    <option value="Matched" <?php echo $found_item['status'] == 'Matched' ? 'selected' : ''; ?>>Matched</option>
                                    <option value="Delivered" <?php echo $found_item['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="Archived" <?php echo $found_item['status'] == 'Archived' ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>
                            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                        </form>

                        <div class="match-section">
                            <h4>Existing Matches</h4>
                            <?php if (count($matches) > 0): ?>
                                <?php foreach ($matches as $match): ?>
                                    <div class="match-card">
                                        <div class="match-info">
                                            <p><strong>Lost Report:</strong> <a href="view_lost.php?id=<?php echo $match['lost_item_id']; ?>"><?php echo htmlspecialchars($match['lost_ref']); ?></a></p>
                                            <p><strong>Passenger:</strong> <?php echo htmlspecialchars($match['passenger_name']); ?></p>
                                            <p><strong>Match Status:</strong> <span class="status-badge <?php echo get_status_class($match['match_status']); ?>"><?php echo htmlspecialchars($match['match_status']); ?></span></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No lost reports have been matched to this found item yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
