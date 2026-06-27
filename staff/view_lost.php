<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('staff');

$lost_item = null;
$item_id = $_GET['id'] ?? null;
$success_message = $error_message = "";

if (!$item_id || !is_numeric($item_id)) {
    header("location: manage_lost.php");
    exit;
}

// Fetch item details
$lost_item = fetch_one("SELECT * FROM lost_items WHERE id = $item_id");

if (!$lost_item) {
    $error_message = "Lost item report not found.";
}

// Handle form submission for status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $new_status = escape_string($_POST['status']);
    
    $sql = "UPDATE lost_items SET status = '$new_status' WHERE id = $item_id";
    if (execute_query($sql)) {
        $success_message = "Report status updated successfully to <strong>{$new_status}</strong>.";
        // Re-fetch the item to show updated status
        $lost_item = fetch_one("SELECT * FROM lost_items WHERE id = $item_id");
    } else {
        $error_message = "Error updating status: " . mysqli_error(get_db_connection());
    }
}

// Fetch potential matches (simple match by type and color)
$potential_matches = [];
if ($lost_item) {
    $item_type = escape_string($lost_item['item_type']);
    $color = escape_string($lost_item['color']);
    
    $match_sql = "SELECT * FROM found_items WHERE item_type = '$item_type' AND status NOT IN ('Delivered', 'Archived') AND description LIKE '%$color%' ORDER BY date_found DESC LIMIT 5";
    $potential_matches = fetch_all($match_sql);
}

// Handle match creation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_match'])) {
    $found_item_id = escape_string($_POST['found_item_id']);
    $staff_id = $_SESSION['id'];

    // Check if match already exists
    $existing_match = fetch_one("SELECT id FROM matches WHERE lost_item_id = $item_id AND found_item_id = $found_item_id");
    
    if (!$existing_match) {
        $insert_match_sql = "INSERT INTO matches (lost_item_id, found_item_id, staff_id) VALUES ($item_id, $found_item_id, $staff_id)";
        if (execute_query($insert_match_sql)) {
            // Update status of both items
            execute_query("UPDATE lost_items SET status = 'Found' WHERE id = $item_id");
            execute_query("UPDATE found_items SET status = 'Matched' WHERE id = $found_item_id");
            $success_message = "Match created successfully! Both item statuses have been updated.";
            // Re-fetch item
            $lost_item = fetch_one("SELECT * FROM lost_items WHERE id = $item_id");
            // Re-fetch matches for display
            $potential_matches = fetch_all($match_sql);
        } else {
            $error_message = "Error creating match: " . mysqli_error(get_db_connection());
        }
    } else {
         $error_message = "A match between these two items already exists.";
    }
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
    <title>View Lost Report - <?php echo SITE_TITLE; ?></title>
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
        .match-card img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        .match-info {
            flex-grow: 1;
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
            <a href="manage_lost.php" class="btn btn-primary" style="margin-bottom: 20px;">&larr; Back to Lost Reports</a>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($lost_item): ?>
                <h2>Lost Item Report: <?php echo htmlspecialchars($lost_item['reference_id']); ?></h2>
                
                <div class="report-details">
                    <div>
                        <h3>Item Details</h3>
                        <?php if ($lost_item['image_path']): ?>
                            <img src="../<?php echo htmlspecialchars($lost_item['image_path']); ?>" alt="Item Image" class="item-image">
                        <?php else: ?>
                            <img src="../assets/images/placeholder.png" alt="No Image Provided" class="item-image">
                        <?php endif; ?>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($lost_item['item_type']); ?></p>
                        <p><strong>Color:</strong> <?php echo htmlspecialchars($lost_item['color'] ?? 'N/A'); ?></p>
                        <p><strong>Date Lost:</strong> <?php echo date('Y-m-d', strtotime($lost_item['date_lost'])); ?></p>
                        <p><strong>Location Lost:</strong> <?php echo htmlspecialchars($lost_item['location_lost'] ?? 'N/A'); ?></p>
                        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($lost_item['description'])); ?></p>
                    </div>
                    
                    <div>
                        <h3>Passenger & Status</h3>
                        <p><strong>Passenger:</strong> <?php echo htmlspecialchars($lost_item['passenger_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($lost_item['passenger_email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($lost_item['passenger_phone'] ?? 'N/A'); ?></p>
                        <p><strong>Flight:</strong> <?php echo htmlspecialchars($lost_item['flight_number'] ?? 'N/A'); ?></p>
                        <p><strong>Reported On:</strong> <?php echo date('Y-m-d H:i', strtotime($lost_item['created_at'])); ?></p>
                        <p><strong>Current Status:</strong> <span class="status-badge <?php echo get_status_class($lost_item['status']); ?>"><?php echo htmlspecialchars($lost_item['status']); ?></span></p>

                        <hr>

                        <h4>Update Status</h4>
                        <form method="POST" action="view_lost.php?id=<?php echo $item_id; ?>">
                            <div class="form-group">
                                <label for="status">Change Status to:</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="Pending" <?php echo $lost_item['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Under Review" <?php echo $lost_item['status'] == 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                    <option value="Found" <?php echo $lost_item['status'] == 'Found' ? 'selected' : ''; ?>>Found</option>
                                    <option value="Ready for Pickup" <?php echo $lost_item['status'] == 'Ready for Pickup' ? 'selected' : ''; ?>>Ready for Pickup</option>
                                    <option value="Closed" <?php echo $lost_item['status'] == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                            </div>
                            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                        </form>

                        <div class="match-section">
                            <h4>Potential Matches (Found Items)</h4>
                            <?php if (count($potential_matches) > 0): ?>
                                <?php foreach ($potential_matches as $match): ?>
                                    <div class="match-card">
                                        <img src="../<?php echo htmlspecialchars($match['image_path'] ?? 'assets/images/placeholder.png'); ?>" alt="Found Item Image">
                                        <div class="match-info">
                                            <p><strong>Ref ID:</strong> <?php echo htmlspecialchars($match['reference_id']); ?></p>
                                            <p><strong>Type:</strong> <?php echo htmlspecialchars($match['item_type']); ?></p>
                                            <p><strong>Found:</strong> <?php echo date('Y-m-d', strtotime($match['date_found'])); ?> at <?php echo htmlspecialchars($match['location_found']); ?></p>
                                            <p><strong>Status:</strong> <span class="status-badge <?php echo get_status_class($match['status']); ?>"><?php echo htmlspecialchars($match['status']); ?></span></p>
                                        </div>
                                        <form method="POST" action="view_lost.php?id=<?php echo $item_id; ?>">
                                            <input type="hidden" name="found_item_id" value="<?php echo $match['id']; ?>">
                                            <button type="submit" name="create_match" class="btn btn-accent" <?php echo $match['status'] == 'Matched' ? 'disabled' : ''; ?>>
                                                <?php echo $match['status'] == 'Matched' ? 'Matched' : 'Create Match'; ?>
                                            </button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No potential matches found based on type and color.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
 

    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
