<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('staff');

$found_items = fetch_all("SELECT * FROM found_items ORDER BY created_at DESC");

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
    <title>Manage Found Items - <?php echo SITE_TITLE; ?></title>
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
            <h2>📦 Found Items Database</h2>
            <p>Manage all items recorded by staff.</p>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Item Type</th>
                            <th>Location Found</th>
                            <th>Date Found</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($found_items) > 0): ?>
                            <?php foreach ($found_items as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['reference_id']); ?></td>
                                    <td><?php echo htmlspecialchars($item['item_type']); ?></td>
                                    <td><?php echo htmlspecialchars($item['location_found']); ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($item['date_found'])); ?></td>
                                    <td><span class="status-badge <?php echo get_status_class($item['status']); ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
                                    <td>
                                        <a href="view_found.php?id=<?php echo $item['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.9em;">View/Match</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">No found items recorded.</td></tr>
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
