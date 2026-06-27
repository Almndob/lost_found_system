<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('staff');

$success_message = $error_message = $reference_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_type = escape_string($_POST['item_type']);
    $description = escape_string($_POST['description']);
    $color = escape_string($_POST['color']);
    $location_found = escape_string($_POST['location_found']);
    $date_found = escape_string($_POST['date_found']);
    $reporter_name = escape_string($_POST['reporter_name']);
    $reporter_contact = escape_string($_POST['reporter_contact']);
    $staff_id = $_SESSION['id'];
    
    // Simple validation
    if (empty($item_type) || empty($description) || empty($location_found) || empty($date_found)) {
        $error_message = "Please fill in all required fields.";
    } else {
        // Generate unique reference ID
        $year = date('Y');
        $sql_count = "SELECT COUNT(*) as count FROM found_items";
        $count_result = fetch_one($sql_count);
        $next_id = $count_result['count'] + 1;
        $reference_id = "FND-{$year}-" . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        // Handle image upload (basic implementation)
        $image_path = null;
        if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] == 0) {
            $target_dir = "../assets/images/found/";
            $file_name = basename($_FILES["item_image"]["name"]);
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $new_file_name = $reference_id . '.' . $file_extension;
            $target_file = $target_dir . $new_file_name;
            
            // Check if directory exists, if not, create it
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            // Move the uploaded file
            if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $target_file)) {
                $image_path = "assets/images/found/" . $new_file_name; // Relative path for DB
            } else {
                $error_message = "Sorry, there was an error uploading your file.";
            }
        }

        if (empty($error_message)) {
            $sql = "INSERT INTO found_items (reference_id, item_type, description, color, location_found, date_found, reporter_name, reporter_contact, image_path, staff_id, status) 
                    VALUES ('$reference_id', '$item_type', '$description', '$color', '$location_found', '$date_found', '$reporter_name', '$reporter_contact', " . ($image_path ? "'$image_path'" : "NULL") . ", '$staff_id', 'New')";
            
            if (execute_query($sql)) {
                $success_message = "Item recorded successfully. Reference ID: <strong>{$reference_id}</strong>.";
                // Clear form data
                $_POST = array();
            } else {
                $error_message = "Error recording item: " . mysqli_error(get_db_connection());
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Found Item - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
        <div class="card">
            <h2>📦 Report Found Item</h2>
            <p>Use this form to record an item found within the airport premises.</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                
                <!-- Item Details -->
                <h3>Item Details</h3>
                <div class="form-group">
                    <label for="item_type">Item Type <span class="required">*</span></label>
                    <select id="item_type" name="item_type" required>
                        <option value="">Select Type</option>
                        <option value="Passport/ID">Passport/ID</option>
                        <option value="Bag/Luggage">Bag/Luggage</option>
                        <option value="Device/Electronics">Device/Electronics</option>
                        <option value="Jewelry/Watch">Jewelry/Watch</option>
                        <option value="Documents">Documents</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">Detailed Description <span class="required">*</span></label>
                    <textarea id="description" name="description" rows="5" required placeholder="Describe the item, including brand, size, and any unique markings."></textarea>
                </div>
                <div class="form-group">
                    <label for="color">Color (Optional)</label>
                    <input type="text" id="color" name="color" placeholder="e.g., Black, Red, Blue">
                </div>

                <!-- Location & Date -->
                <h3>Found Details</h3>
                <div class="form-group">
                    <label for="date_found">Date Found <span class="required">*</span></label>
                    <input type="date" id="date_found" name="date_found" required>
                </div>
                <div class="form-group">
                    <label for="location_found">Location Found <span class="required">*</span></label>
                    <select id="location_found" name="location_found" required>
                        <option value="">Select Location</option>
                        <option value="Departure Hall">Departure Hall</option>
                        <option value="Arrival Gate">Arrival Gate</option>
                        <option value="Security Checkpoint">Security Checkpoint</option>
                        <option value="Baggage Claim">Baggage Claim</option>
                        <option value="Restroom">Restroom</option>
                        <option value="Staff Office">Staff Office</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="item_image">Upload Image (Optional)</label>
                    <input type="file" id="item_image" name="item_image" accept="image/*">
                </div>

                <!-- Finder Info -->
                <h3>Finder Information (Optional)</h3>
                <div class="form-group">
                    <label for="reporter_name">Finder Name</label>
                    <input type="text" id="reporter_name" name="reporter_name">
                </div>
                <div class="form-group">
                    <label for="reporter_contact">Finder Contact</label>
                    <input type="text" id="reporter_contact" name="reporter_contact">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-accent btn-block">Record Found Item</button>
                </div>
            </form>
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
