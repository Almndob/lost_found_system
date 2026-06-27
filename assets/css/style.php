<?php
header("Content-type: text/css; charset: UTF-8");
// Assume config.php is included by the calling script, or include it here if this file is accessed directly
// For simplicity in this non-MVC structure, we'll use a static version of the constants.
// A proper implementation would load these from the DB, but that requires a different file structure.

// Load settings from DB (re-implementing the logic here)
// Note: This requires a working database connection.
require_once '../../config.php';
require_once '../../includes/db.php';

$primary_color = PRIMARY_COLOR;
$accent_color = ACCENT_COLOR;

?>
:root {
    --primary-color: <?php echo $primary_color; ?>; /* Airport Blue */
    --accent-color: <?php echo $accent_color; ?>; /* Golden Button Highlights */
    --bg-color: #f9fafc;
    --text-color: #1a1a1a;
    --white: #ffffff;
    --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.08);
    --border-radius: 16px;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Poppins', 'Inter', sans-serif;
    color: var(--text-color);
    background-color: var(--bg-color);
    line-height: 1.6;
}

a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.3s;
}

a:hover {
    color: var(--accent-color);
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 32px 0;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
    color: var(--primary-color);
    margin-bottom: 16px;
}

h1 { font-size: 2.5em; }
h2 { font-size: 2em; }

/* Buttons */
.btn {
    display: inline-block;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: var(--primary-color);
    color: var(--white);
}

.btn-primary:hover {
    background-color: #0040a0;
}

.btn-accent {
    background-color: var(--accent-color);
    color: var(--text-color);
}

.btn-accent:hover {
    background-color: #ff9900;
}

.btn-block {
    width: 100%;
    margin-top: 10px;
}

/* Forms */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

.form-group input[type="text"],
.form-group input[type="password"],
.form-group input[type="email"],
.form-group input[type="date"],
.form-group input[type="file"],
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1em;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--primary-color);
    outline: none;
}

/* Cards */
.card {
    background-color: var(--white);
    padding: 24px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    margin-bottom: 20px;
}

/* Alerts */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-weight: 500;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Dashboard/Analytics */
.dashboard-grid, .analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.kpi-card {
    text-align: center;
    border-left: 5px solid var(--primary-color);
    padding: 20px;
}

.kpi-card h3 {
    font-size: 2.5em;
    margin-bottom: 5px;
    color: var(--text-color);
}

.kpi-card p {
    color: #6c757d;
    font-weight: 500;
}

.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
    margin-top: 20px;
}

/* Sidebar */
.dashboard-layout {
    display: flex;
    min-height: calc(100vh - 100px); /* Adjust based on header/footer height */
}

.sidebar {
    width: 250px;
    background-color: var(--white);
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
    padding: 20px;
    flex-shrink: 0;
}

.sidebar-header {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.sidebar-header h3 {
    margin: 0;
    font-size: 1.2em;
    color: var(--primary-color);
}

.sidebar-header p {
    margin: 5px 0 0;
    color: #6c757d;
    font-size: 0.9em;
}

.sidebar-nav ul {
    list-style: none;
    padding: 0;
}

.sidebar-nav li {
    margin-bottom: 10px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    color: var(--text-color);
    border-radius: 8px;
    transition: background-color 0.3s, color 0.3s;
}

.sidebar-nav a:hover {
    background-color: #f0f4f7;
    color: var(--primary-color);
}

.sidebar-nav li.active a {
    background-color: var(--primary-color);
    color: var(--white);
}

.sidebar-nav li.active a .icon {
    color: var(--white);
}

.sidebar-nav .icon {
    margin-right: 10px;
    font-size: 1.2em;
    color: var(--primary-color);
}

.sidebar-footer {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

/* Main Content Area */
.dashboard-content {
    flex-grow: 1;
    padding: 20px;
}

/* Header/Navigation (To be used in includes/header.php) */
header {
    background-color: var(--white);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    padding: 15px 0;
}

header .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0;
}

.logo {
    font-size: 1.5em;
    font-weight: 700;
    color: var(--primary-color);
}

nav a {
    margin-left: 20px;
    padding: 5px 10px;
    color: var(--text-color);
    font-weight: 500;
}

nav a:hover {
    color: var(--primary-color);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container {
        padding: 16px;
    }
    h1 { font-size: 2em; }
    h2 { font-size: 1.5em; }
    header .container {
        flex-direction: column;
    }
    nav {
        margin-top: 10px;
    }
    nav a {
        display: block;
        margin: 5px 0;
        text-align: center;
    }
}
