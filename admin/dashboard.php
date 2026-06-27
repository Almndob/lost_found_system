<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

require_role('admin');

// 1. KPI Data
$total_lost = fetch_one("SELECT COUNT(*) as count FROM lost_items")['count'];
$total_found = fetch_one("SELECT COUNT(*) as count FROM found_items")['count'];
$delivered_items = fetch_one("SELECT COUNT(*) as count FROM found_items WHERE status = 'Delivered'")['count'];
$total_users = fetch_one("SELECT COUNT(*) as count FROM users")['count'];

// 2. Found vs Lost Ratio
$lost_vs_found = [
    'Lost' => $total_lost,
    'Found' => $total_found
];

// 3. Common Item Types (Top 5)
$top_items = fetch_all("SELECT item_type, COUNT(*) as count FROM lost_items GROUP BY item_type ORDER BY count DESC LIMIT 5");

// Function to get status badge class (copied from staff dashboard)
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
    <title>Admin Dashboard - <?php echo SITE_TITLE; ?></title>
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
        .analytics-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        .chart-container {
            height: 300px;
            padding: 20px;
        }
        .top-items-list {
            list-style: none;
            padding: 0;
        }
        .top-items-list li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
        }
        .top-items-list li:last-child {
            border-bottom: none;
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
            .analytics-grid {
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
            <h2>Admin Dashboard - System Overview</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Admin'); ?>! Full control over the Lost & Found System.</p>

        <section class="dashboard-grid">
            <div class="card kpi-card" style="border-color: var(--primary-color);">
                <h3><?php echo $total_lost; ?></h3>
                <p>Total Lost Reports</p>
            </div>
            <div class="card kpi-card" style="border-color: var(--accent-color);">
                <h3><?php echo $total_found; ?></h3>
                <p>Total Found Items</p>
            </div>
            <div class="card kpi-card" style="border-color: #28a745;">
                <h3><?php echo $delivered_items; ?></h3>
                <p>Items Delivered</p>
            </div>
            <div class="card kpi-card" style="border-color: #007bff;">
                <h3><?php echo $total_users; ?></h3>
                <p>System Users</p>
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
                <h3>System Management Links</h3>
                <p>Quick access to administrative tasks.</p>
                <ul class="top-items-list" style="margin-top: 15px;">
                    <li><a href="manage_users.php">Manage Staff & Admins</a></li>
                    <li><a href="manage_lost.php">Full Lost Items Database</a></li>
                    <li><a href="manage_found.php">Full Found Items Database</a></li>
                    <li><a href="reports.php">Generate Reports & Analytics</a></li>
                    <li><a href="settings.php">System Settings</a></li>
                </ul>
            </div>
            <div class="card">
                <h3>Top 5 Lost Item Types</h3>
                <div class="chart-container">
                    <canvas id="topItemsChart"></canvas>
                </div>
                <ul class="top-items-list" style="display: none;">
                    <?php if (count($top_items) > 0): ?>
                        <?php foreach ($top_items as $item): ?>
                            <li>
                                <span><?php echo htmlspecialchars($item['item_type']); ?></span>
                                <strong><?php echo htmlspecialchars($item['count']); ?></strong>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No data available.</li>
                    <?php endif; ?>
                </ul>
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
        const topItems = <?php echo json_encode($top_items); ?>;

        // Chart 1: Lost vs Found
        new Chart(document.getElementById('lostFoundChart'), {
            type: 'pie',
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
                        text: 'Lost vs Found Item Count'
                    }
                }
            }
        });

        // Chart 2: Top Item Types
        const itemLabels = topItems.map(item => item.item_type);
        const itemCounts = topItems.map(item => item.count);

        new Chart(document.getElementById('topItemsChart'), {
            type: 'bar',
            data: {
                labels: itemLabels,
                datasets: [{
                    label: 'Number of Reports',
                    data: itemCounts,
                    backgroundColor: '<?php echo PRIMARY_COLOR; ?>',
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
                        text: 'Top 5 Lost Item Types'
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
