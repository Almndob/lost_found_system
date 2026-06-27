<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

$success_message = $error_message = $reference_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passenger_name = escape_string($_POST['passenger_name']);
    $passenger_email = escape_string($_POST['passenger_email']);
    $passenger_phone = escape_string($_POST['passenger_phone']);
    $flight_number = escape_string($_POST['flight_number']);
    $date_lost = escape_string($_POST['date_lost']);
    $item_type = escape_string($_POST['item_type']);
    $description = escape_string($_POST['description']);
    $color = escape_string($_POST['color']);
    $location_lost = escape_string($_POST['location_lost']);
    
    // Simple validation
    if (empty($passenger_name) || empty($passenger_email) || empty($date_lost) || empty($item_type) || empty($description)) {
        $error_message = "Please fill in all required fields.";
    } else {
        // Generate unique reference ID
        $year = date('Y');
        $sql_count = "SELECT COUNT(*) as count FROM lost_items";
        $count_result = fetch_one($sql_count);
        $next_id = $count_result['count'] + 1;
        $reference_id = "LST-{$year}-" . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        // Handle image upload (basic implementation)
        $image_path = null;
        if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] == 0) {
            $target_dir = "assets/images/lost/";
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
                $image_path = $target_file;
            } else {
                $error_message = "Sorry, there was an error uploading your file.";
            }
        }

        if (empty($error_message)) {
            $sql = "INSERT INTO lost_items (reference_id, passenger_name, passenger_email, passenger_phone, flight_number, date_lost, item_type, description, color, location_lost, image_path, status) 
                    VALUES ('$reference_id', '$passenger_name', '$passenger_email', '$passenger_phone', '$flight_number', '$date_lost', '$item_type', '$description', '$color', '$location_lost', " . ($image_path ? "'$image_path'" : "NULL") . ", 'Pending')";
            
            if (execute_query($sql)) {
                $success_message = "Your report has been submitted successfully. Your Reference ID is: <strong>{$reference_id}</strong>. Please use this ID to track your request.";
                // Clear form data
                $_POST = array();
            } else {
                $error_message = "Error submitting report: " . mysqli_error(get_db_connection());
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
    <title>Report Lost Item - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="card">
            <h2>📢 Report Lost Item</h2>
            <p>Please provide detailed information about the item you lost at the airport.</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                    <p><a href="track.php">Track your request now.</a></p>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                
                <!-- Step 1: Personal Info & Loss Details -->
                <h3>1. Loss Details</h3>
                <div class="form-group">
                    <label for="date_lost">Date Lost <span class="required">*</span></label>
                    <input type="date" id="date_lost" name="date_lost" value="<?php echo $_POST['date_lost'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="location_lost">Approximate Location Lost</label>
                    <select id="location_lost" name="location_lost">
                        <option value="">Select Location (Optional)</option>
                        <option value="Departure Hall">Departure Hall</option>
                        <option value="Arrival Gate">Arrival Gate</option>
                        <option value="Security Checkpoint">Security Checkpoint</option>
                        <option value="Baggage Claim">Baggage Claim</option>
                        <option value="Restroom">Restroom</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="flight_number">Flight Number (Optional)</label>
                    <input type="text" id="flight_number" name="flight_number" value="<?php echo $_POST['flight_number'] ?? ''; ?>" placeholder="e.g., EK201">
                </div>

                <!-- Step 2: Item Details -->
                <h3>2. Item Details</h3>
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
                    <textarea id="description" name="description" rows="5" required placeholder="Describe the item, including brand, size, and any unique markings."><?php echo $_POST['description'] ?? ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="color">Color (Optional)</label>
                    <input type="text" id="color" name="color" value="<?php echo $_POST['color'] ?? ''; ?>" placeholder="e.g., Black, Red, Blue">
                </div>
                <div class="form-group">
                    <label for="item_image">Upload Photo (Optional)</label>
                    <input type="file" id="item_image" name="item_image" accept="image/*">
                </div>

                <!-- Step 3: Contact Info -->
                <h3>3. Contact Information</h3>
                <div class="form-group">
                    <label for="passenger_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="passenger_name" name="passenger_name" value="<?php echo $_POST['passenger_name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="passenger_email">Email Address <span class="required">*</span></label>
                    <input type="email" id="passenger_email" name="passenger_email" value="<?php echo $_POST['passenger_email'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="passenger_phone">Phone Number (Optional)</label>
                    <input type="text" id="passenger_phone" name="passenger_phone" value="<?php echo $_POST['passenger_phone'] ?? ''; ?>" placeholder="Include country code">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit Lost Item Report</button>
                </div>
            </form>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
