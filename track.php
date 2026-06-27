<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

$report = null;
$reference_id = $_GET['ref'] ?? '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" || !empty($reference_id)) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $reference_id = escape_string($_POST['reference_id'] ?? '');
    } else {
        $reference_id = escape_string($reference_id);
    }

    if (!empty($reference_id)) {
        $sql = "SELECT * FROM lost_items WHERE reference_id = '$reference_id'";
        $report = fetch_one($sql);

        if (!$report) {
            $error_message = "No report found with Reference ID: " . htmlspecialchars($reference_id);
        }
    } else {
        $error_message = "Please enter a Reference ID.";
    }
}

// Define the progress timeline steps
$timeline_steps = [
    'Submitted',
    'Under Review',
    'Found',
    'Ready for Pickup',
    'Closed'
];

function get_step_status($current_status, $step_name) {
    global $timeline_steps;
    $current_index = array_search($current_status, $timeline_steps);
    $step_index = array_search($step_name, $timeline_steps);

    if ($current_index === false) return 'pending';
    if ($step_index === false) return 'pending';

    if ($step_index <= $current_index) {
        return 'completed';
    }
    return 'pending';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Request - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 50px 0;
        }
        .timeline::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 4px;
            background: #ccc;
            z-index: 1;
        }
        .timeline-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        .timeline-step .circle {
            width: 30px;
            height: 30px;
            background: #ccc;
            border-radius: 50%;
            margin: 0 auto 10px;
            position: relative;
            border: 4px solid var(--white);
            transition: background 0.3s;
        }
        .timeline-step.completed .circle {
            background: #28a745; /* Green */
        }
        .timeline-step.active .circle {
            background: var(--primary-color);
        }
        .timeline-step.completed .label, .timeline-step.active .label {
            font-weight: bold;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2>🧭 Track Your Request</h2>
            <p>Enter the Reference ID you received when submitting your lost item report.</p>

            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label for="reference_id">Reference ID</label>
                    <input type="text" id="reference_id" name="reference_id" value="<?php echo htmlspecialchars($reference_id); ?>" placeholder="e.g., LST-2025-00045" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Track Status</button>
                </div>
            </form>
        </div>

        <?php if ($report): ?>
            <div class="card" style="margin-top: 30px;">
                <h3>Report Details for: <?php echo htmlspecialchars($report['reference_id']); ?></h3>
                <p><strong>Current Status:</strong> <span style="font-size: 1.2em; font-weight: bold; color: <?php echo $report['status'] == 'Closed' ? '#28a745' : ($report['status'] == 'Found' ? '#ffb400' : blue); ?>;"><?php echo htmlspecialchars($report['status']); ?></span></p>
                <p><strong>Last Updated:</strong> <?php echo date('d M Y', strtotime($report['updated_at'])); ?></p>
                <hr>
                
                <h4>Progress Timeline</h4>
                <div class="timeline">
                    <?php foreach ($timeline_steps as $step): ?>
                        <?php 
                            $status = get_step_status($report['status'], $step);
                            $class = strtolower($report['status']) == strtolower($step) ? 'active' : ($status == 'completed' ? 'completed' : 'pending');
                        ?>
                        <div class="timeline-step <?php echo $class; ?>">
                            <div class="circle"></div>
                            <div class="label"><?php echo $step; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h4>Item Information</h4>
                <p><strong>Item Type:</strong> <?php echo htmlspecialchars($report['item_type']); ?></p>
                <p><strong>Date Lost:</strong> <?php echo date('d M Y', strtotime($report['date_lost'])); ?></p>
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                
                <?php if ($report['status'] == 'Ready for Pickup'): ?>
                    <div class="alert alert-success" style="margin-top: 20px;">
                        <p><strong>Great News!</strong> Your item has been found and is ready for pickup. Please contact our Lost & Found office at [Phone Number] or [Email Address] to arrange collection.</p>
                    </div>
                <?php endif; ?>

            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
