<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

$search_results = [];
$search_performed = false;

// Get distinct item types for filter
$item_types = fetch_all("SELECT DISTINCT item_type FROM found_items ORDER BY item_type ASC");

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {
    $search_performed = true;
    
    $item_type = escape_string($_GET['item_type'] ?? '');
    $color = escape_string($_GET['color'] ?? '');
    $date_found = escape_string($_GET['date_found'] ?? '');
    
    $where_clauses = ["status IN ('New', 'Reviewed', 'Matched')"]; // Only show items that are not delivered/archived

    if (!empty($item_type)) {
        $where_clauses[] = "item_type = '$item_type'";
    }
    if (!empty($color)) {
        $where_clauses[] = "color LIKE '%$color%'";
    }
    if (!empty($date_found)) {
        $where_clauses[] = "DATE(date_found) = '$date_found'";
    }

    $where_sql = implode(' AND ', $where_clauses);
    $sql = "SELECT * FROM found_items WHERE $where_sql ORDER BY date_found DESC";
    
    $search_results = fetch_all($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Found Items - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .search-filters {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .search-filters .form-group {
            flex: 1;
            min-width: 150px;
            margin-bottom: 0;
        }
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .item-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .item-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .item-card h4 {
            margin-bottom: 5px;
            color: var(--primary-color);
        }
        .item-card p {
            font-size: 0.9em;
            color: #555;
            flex-grow: 1;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            border: 2px dashed #ccc;
            border-radius: var(--border-radius);
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="container">
        <h2>🔍 Search Found Items</h2>
        <p>Browse through items that have been reported as found at the airport. If you find a match, please use the Reference ID to contact us.</p>

        <div class="card">
            <form method="GET" action="search.php">
                <input type="hidden" name="search" value="1">
                <div class="search-filters">
                    <div class="form-group">
                        <label for="item_type">Item Type</label>
                        <select id="item_type" name="item_type">
                            <option value="">All Types</option>
                            <?php foreach ($item_types as $type): ?>
                                <option value="<?php echo htmlspecialchars($type['item_type']); ?>" <?php echo (isset($_GET['item_type']) && $_GET['item_type'] == $type['item_type']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($type['item_type']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="color">Color</label>
                        <input type="text" id="color" name="color" placeholder="e.g., Red" value="<?php echo $_GET['color'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="date_found">Found Date (Approx.)</label>
                        <input type="date" id="date_found" name="date_found" value="<?php echo $_GET['date_found'] ?? ''; ?>">
                    </div>
                    <div class="form-group" style="flex: 0 0 auto; align-self: flex-end;">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($search_performed): ?>
            <h3>Search Results (<?php echo count($search_results); ?> items)</h3>
            <?php if (count($search_results) > 0): ?>
                <div class="results-grid">
                    <?php foreach ($search_results as $item): ?>
                        <div class="card item-card">
                            <img src="<?php echo $item['image_path'] ?? 'assets/images/placeholder.png'; ?>" alt="<?php echo htmlspecialchars($item['item_type']); ?>">
                            <h4><?php echo htmlspecialchars($item['item_type']); ?></h4>
                            <p><strong>Ref ID:</strong> <?php echo htmlspecialchars($item['reference_id']); ?></p>
                            <p><strong>Found Location:</strong> <?php echo htmlspecialchars($item['location_found']); ?></p>
                            <p><strong>Description:</strong> <?php echo substr(htmlspecialchars($item['description']), 0, 100) . '...'; ?></p>
                            <p><strong>Status:</strong> <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $item['status'])); ?>"><?php echo htmlspecialchars($item['status']); ?></span></p>
                            <a href="track.php?ref=<?php echo $item['reference_id']; ?>" class="btn btn-primary btn-block" style="margin-top: auto;">Report as Mine</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <img src="assets/images/empty-box.png" alt="No results" style="width: 80px; margin-bottom: 10px;">
                    <h4>No items found.</h4>
                    <p>Try adjusting your search filters or <a href="report_lost.php">report your lost item</a>.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <p>Enter your search criteria above to find a matching item.</p>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
