<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('admin');

$report_data = [];
$report_title = "Overall System Report";

// Fetch data for the default report (Overall Summary)
$report_data['total_lost'] = fetch_one("SELECT COUNT(*) as count FROM lost_items")['count'];
$report_data['total_found'] = fetch_one("SELECT COUNT(*) as count FROM found_items")['count'];
$report_data['delivered_items'] = fetch_one("SELECT COUNT(*) as count FROM found_items WHERE status = 'Delivered'")['count'];
$report_data['pending_lost'] = fetch_one("SELECT COUNT(*) as count FROM lost_items WHERE status IN ('Pending', 'Under Review')")['count'];
$report_data['pending_found'] = fetch_one("SELECT COUNT(*) as count FROM found_items WHERE status IN ('New', 'Reviewed')")['count'];
$report_data['total_matches'] = fetch_one("SELECT COUNT(*) as count FROM matches")['count'];

// Common Item Types (Top 5)
$report_data['top_lost_items'] = fetch_all("SELECT item_type, COUNT(*) as count FROM lost_items GROUP BY item_type ORDER BY count DESC LIMIT 5");
$report_data['top_found_items'] = fetch_all("SELECT item_type, COUNT(*) as count FROM found_items GROUP BY item_type ORDER BY count DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .report-card {
            text-align: center;
            border-left: 5px solid var(--primary-color);
            padding: 20px;
        }
        .report-card h3 {
            font-size: 2.5em;
            margin: 0;
            color: var(--text-color);
        }
        .report-card p {
            margin: 0;
            font-size: 1.1em;
            color: #666;
        }
        .list-report {
            list-style: none;
            padding: 0;
        }
        .list-report li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
        <div class="card">
            <h2>📑 System Reports: <?php echo $report_title; ?></h2>
            <p>Generate and view key performance indicators and summaries.</p>

            <div class="report-grid">
                <div class="card report-card" style="border-color: var(--primary-color);">
                    <h3><?php echo $report_data['total_lost']; ?></h3>
                    <p>Total Lost Reports</p>
                </div>
                <div class="card report-card" style="border-color: var(--accent-color);">
                    <h3><?php echo $report_data['total_found']; ?></h3>
                    <p>Total Found Items</p>
                </div>
                <div class="card report-card" style="border-color: #28a745;">
                    <h3><?php echo $report_data['delivered_items']; ?></h3>
                    <p>Items Delivered</p>
                </div>
                <div class="card report-card" style="border-color: #dc3545;">
                    <h3><?php echo $report_data['pending_lost']; ?></h3>
                    <p>Pending Lost</p>
                </div>
            </div>

            <div class="report-grid">
                <div class="card">
                    <h4>Top 5 Lost Item Categories</h4>
                    <ul class="list-report">
                        <?php foreach ($report_data['top_lost_items'] as $item): ?>
                            <li>
                                <span><?php echo htmlspecialchars($item['item_type']); ?></span>
                                <strong><?php echo htmlspecialchars($item['count']); ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="card">
                    <h4>Top 5 Found Item Categories</h4>
                    <ul class="list-report">
                        <?php foreach ($report_data['top_found_items'] as $item): ?>
                            <li>
                                <span><?php echo htmlspecialchars($item['item_type']); ?></span>
                                <strong><?php echo htmlspecialchars($item['count']); ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="card">
                    <h4>Match & Pending Status</h4>
                    <ul class="list-report">
                        <li><span>Total Matches</span> <strong><?php echo $report_data['total_matches']; ?></strong></li>
                        <li><span>Pending Lost Reports</span> <strong><?php echo $report_data['pending_lost']; ?></strong></li>
                        <li><span>New/Reviewed Found Items</span> <strong><?php echo $report_data['pending_found']; ?></strong></li>
                        <li><span>Lost:Found Ratio</span> <strong><?php echo number_format($report_data['total_lost'] / max(1, $report_data['total_found']), 2); ?>:1</strong></li>
                    </ul>
                </div>
            </div>

            <!-- <div class="form-group" style="text-align: right;">
                <a href="#" class="btn btn-primary">Export Report (PDF/CSV)</a>
            </div> -->
        </div>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
