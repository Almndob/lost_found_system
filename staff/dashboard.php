<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('staff');

$total_lost = fetch_one("SELECT COUNT(*) as count FROM lost_items")['count'];
$total_found = fetch_one("SELECT COUNT(*) as count FROM found_items")['count'];
$pending_lost = fetch_one("SELECT COUNT(*) as count FROM lost_items WHERE status IN ('Pending', 'Under Review')")['count'];
$delivered_found = fetch_one("SELECT COUNT(*) as count FROM found_items WHERE status = 'Delivered'")['count'];

// Fetch recent reports
$recent_lost = fetch_all("SELECT * FROM lost_items ORDER BY created_at DESC LIMIT 5");
$recent_found = fetch_all("SELECT * FROM found_items ORDER BY created_at DESC LIMIT 5");

// Function to get status badge class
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
    <title>Staff Dashboard - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .kpi-card {
            text-align: center;
            border-left: 5px solid var(--primary-color);
            padding: 20px;
        }
        .kpi-card h3 {
            font-size: 2.5em;
            margin: 0;
            color: var(--text-color);
        }
        .kpi-card p {
            margin: 0;
            font-size: 1.1em;
            color: #666;
        }
        .recent-reports {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .report-list table {
            width: 100%;
            border-collapse: collapse;
        }
        .report-list th, .report-list td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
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

        @media (max-width: 768px) {
            .recent-reports {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-layout">
        <?php include '../includes/sidebar.php'; ?>
        <main class="dashboard-content container">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Staff'); ?>!</h2>
            <p>Overview of Lost & Found operations.</p>

        <section class="dashboard-grid">
            <div class="card kpi-card" style="border-color: var(--primary-color);">
                <h3><?php echo $total_lost; ?></h3>
                <p>Total Lost Reports</p>
            </div>
            <div class="card kpi-card" style="border-color: var(--accent-color);">
                <h3><?php echo $total_found; ?></h3>
                <p>Total Found Items</p>
            </div>
            <div class="card kpi-card" style="border-color: #dc3545;">
                <h3><?php echo $pending_lost; ?></h3>
                <p>Pending Lost Reports</p>
            </div>
            <div class="card kpi-card" style="border-color: #28a745;">
                <h3><?php echo $delivered_found; ?></h3>
                <p>Items Delivered</p>
            </div>
        </section>

        <section class="analytics-grid">
            <div class="card">
                <h3>Lost vs Found Ratio</h3>
                <div class="chart-container">
                    <canvas id="lostFoundChart"></canvas>
                </div>
            </div>
            <div class="card">
                <h3>Pending Reports</h3>
                <div class="chart-container">
                    <canvas id="pendingReportsChart"></canvas>
                </div>
            </div>
        </section>

        <section class="recent-reports">
            <div class="report-list card">
                <h3>Recent Lost Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Item Type</th>
                            <th>Date Lost</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_lost) > 0): ?>
                            <?php foreach ($recent_lost as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['reference_id']); ?></td>
                                    <td><?php echo htmlspecialchars($item['item_type']); ?></td>
                                    <td><?php echo date('M d', strtotime($item['date_lost'])); ?></td>
                                    <td><span class="status-badge <?php echo get_status_class($item['status']); ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
                                    <td><a href="view_lost.php?id=<?php echo $item['id']; ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No recent lost reports.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <p style="text-align: right; margin-top: 15px;"><a href="manage_lost.php">View All Lost Items &raquo;</a></p>
            </div>

            <div class="report-list card">
                <h3>Recent Found Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Item Type</th>
                            <th>Date Found</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_found) > 0): ?>
                            <?php foreach ($recent_found as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['reference_id']); ?></td>
                                    <td><?php echo htmlspecialchars($item['item_type']); ?></td>
                                    <td><?php echo date('M d', strtotime($item['date_found'])); ?></td>
                                    <td><span class="status-badge <?php echo get_status_class($item['status']); ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
                                    <td><a href="view_found.php?id=<?php echo $item['id']; ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No recent found items.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <p style="text-align: right; margin-top: 15px;"><a href="manage_found.php">View All Found Items &raquo;</a></p>
            </div>
        </section>
            </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        // Data from PHP
        const totalLost = <?php echo $total_lost; ?>;
        const totalFound = <?php echo $total_found; ?>;
        const pendingLost = <?php echo $pending_lost; ?>;
        const deliveredFound = <?php echo $delivered_found; ?>;

        // Chart 1: Lost vs Found
        new Chart(document.getElementById('lostFoundChart'), {
            type: 'doughnut',
            data: {
                labels: ['Total Lost', 'Total Found'],
                datasets: [{
                    data: [totalLost, totalFound],
                    backgroundColor: ['<?php echo PRIMARY_COLOR; ?>', '<?php echo ACCENT_COLOR; ?>'],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: 'Lost vs Found Items'
                    }
                }
            }
        });

        // Chart 2: Pending Reports
        new Chart(document.getElementById('pendingReportsChart'), {
            type: 'bar',
            data: {
                labels: ['Pending Lost', 'Delivered Found'],
                datasets: [{
                    label: 'Count',
                    data: [pendingLost, deliveredFound],
                    backgroundColor: ['#dc3545', '#28a745'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    title: {
                        display: true,
                        text: 'Pending & Delivered Status'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
