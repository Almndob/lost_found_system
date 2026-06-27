<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: var(--primary-color);
            color: var(--white);
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
        }
        .hero-section h1 {
            color: var(--white);
            font-size: 3em;
            margin-bottom: 10px;
        }
        .hero-section p {
            font-size: 1.2em;
            margin-bottom: 30px;
        }
        .hero-buttons .btn {
            margin: 10px;
            min-width: 200px;
            font-size: 1.1em;
        }
        .how-it-works {
            text-align: center;
            margin-bottom: 50px;
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .step-card {
            padding: 30px;
            text-align: center;
        }
        .step-card h3 {
            color: var(--accent-color);
            font-size: 2em;
            margin-bottom: 10px;
        }
        .quick-links {
            display: flex;
            gap: 20px;
            margin-bottom: 50px;
        }
        .quick-link-card {
            flex: 1;
            padding: 40px;
            text-align: center;
            font-size: 1.5em;
            font-weight: 700;
            color: var(--white);
            transition: transform 0.3s, opacity 0.3s;
        }
        .quick-link-card:hover {
            transform: translateY(-5px);
            opacity: 0.9;
        }
        .quick-link-card.lost {
            background-color: var(--primary-color);
        }
        .quick-link-card.search {
            background-color: var(--accent-color);
            color: var(--text-color);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <section class="hero-section">
            <div class="container">
                <h1>✈️ Find or Report Lost Items at <?php echo SITE_TITLE; ?></h1>
                <p>Our service helps passengers recover their belongings quickly and securely.</p>
                <div class="hero-buttons">
                    <a href="search.php" class="btn btn-accent">🔍 Search Found Items</a>
                    <a href="report_lost.php" class="btn btn-primary">📢 Report Lost Item</a>
                </div>
            </div>
        </section>

        <div class="container">
            <section class="how-it-works">
                <h2>How It Works</h2>
                <div class="steps-grid">
                    <div class="card step-card">
                        <h3>1️⃣</h3>
                        <h4>Submit a Report</h4>
                        <p>Fill out a simple form with details of your lost item and contact information.</p>
                    </div>
                    <div class="card step-card">
                        <h3>2️⃣</h3>
                        <h4>We Investigate</h4>
                        <p>Our staff cross-reference your report with items found across the airport.</p>
                    </div>
                    <div class="card step-card">
                        <h3>3️⃣</h3>
                        <h4>Collect Your Item</h4>
                        <p>Once a match is found, we will contact you to arrange a secure pickup.</p>
                    </div>
                </div>
            </section>

            <section class="quick-links">
                <a href="report_lost.php" class="card quick-link-card lost">Report Lost Item</a>
                <a href="search.php" class="card quick-link-card search">Search Found Items</a>
            </section>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
