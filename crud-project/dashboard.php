<?php
session_start();
include "config.php";

// --- SECURITY: ROLE-BASED ACCESS CONTROL ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: user_products.php");
    exit();
}

// Display name
$displayName = isset($_SESSION['fname']) ? $_SESSION['fname'] : $_SESSION['role'];

// --- DATA FETCHING ---
$today = date('Y-m-d');

// Today's Sales
$sales_query = "SELECT SUM(total_price) as daily_total 
                FROM customer_orders 
                WHERE DATE(order_date) = '$today' AND status = 'Delivered'";
$sales_result = $conn->query($sales_query);
$sales_data = $sales_result->fetch_assoc();
$daily_earnings = $sales_data['daily_total'] ?? 0;

// Pending Orders
$pending_query = "SELECT COUNT(*) as total_pending FROM customer_orders WHERE status = 'Pending'";
$pending_res = $conn->query($pending_query);
$pending_count = $pending_res->fetch_assoc()['total_pending'];

// Low Stock
$low_stock_query = "SELECT product_name, stock, reorder_level FROM products WHERE stock <= reorder_level";
$low_stock_result = $conn->query($low_stock_query);
$low_stock_count = $low_stock_result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #ffffff;
    color: #000000;
}

/* HEADER */
.header {
    background: #000000;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo img {
    height: 45px;
    width: auto;
}

.logo span {
    color: #ffffff;
    font-size: 1.4rem;
    font-weight: bold;
}

.logout {
    background: #ffffff;
    color: #000000;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    border: 1px solid #000000;
}

.logout:hover {
    background: #000000;
    color: #ffffff;
    border: 1px solid #ffffff;
}

/* CONTAINER */
.container {
    padding: 40px 10%;
}

.welcome-msg h2 {
    margin: 0;
    font-size: 1.8rem;
}

.welcome-msg p {
    color: #555;
}

/* STATS */
.stats-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-item {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #000000;
    text-align: center;
}

.stat-item span {
    font-size: 0.8rem;
    color: #555;
    text-transform: uppercase;
}

.stat-item strong {
    font-size: 1.6rem;
}

/* ALERT */
.alert-box {
    background: #f5f5f5;
    border: 2px solid #000000;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 40px;
}

.alert-box h3 {
    margin-top: 0;
}

.alert-table {
    width: 100%;
    border-collapse: collapse;
}

.alert-table th,
.alert-table td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
    text-align: left;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #000000;
    transition: 0.3s;
}

.card:hover {
    background: #000000;
    color: #ffffff;
}

.card h2 {
    margin-top: 0;
}

.card p {
    font-size: 0.9rem;
}

.card a {
    text-decoration: none;
    font-weight: bold;
    color: inherit;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 30px;
    font-size: 14px;
    color: #555;
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">
        <img src="uploads\dsp.jpg" alt="Logo">
        <span>Admin Dashboard</span>
    </div>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">

    <div class="welcome-msg">
        <h2>Welcome back, <?php echo ucfirst($displayName); ?>!</h2>
        <p>Administrator Control Panel</p>
    </div>

    <div class="stats-bar">
        <div class="stat-item">
            <span>Today's Sales</span>
            <strong>₱<?php echo number_format($daily_earnings, 2); ?></strong>
        </div>
        <div class="stat-item">
            <span>Pending Orders</span>
            <strong><?php echo $pending_count; ?></strong>
        </div>
        <div class="stat-item">
            <span>Low Stock Items</span>
            <strong><?php echo $low_stock_count; ?></strong>
        </div>
    </div>

    <?php if ($low_stock_count > 0): ?>
    <div class="alert-box">
        <h3>Low Stock Alert</h3>
        <table class="alert-table">
            <tr>
                <th>Product</th>
                <th>Stock</th>
                <th>Minimum</th>
                <th>Action</th>
            </tr>
            <?php while($item = $low_stock_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                <td><?php echo $item['stock']; ?></td>
                <td><?php echo $item['reorder_level']; ?></td>
                <td><a href="inventory.php">Restock</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <?php endif; ?>

    <div class="cards">
        <div class="card">
            <h2>Inventory</h2>
            <p>Manage products and stock levels.</p>
            <a href="inventory.php">Open →</a>
        </div>

        <div class="card">
            <h2>Customer Orders</h2>
            <p>View and update orders.</p>
            <a href="view_customer_orders.php">Open →</a>
        </div>

        <div class="card">
            <h2>Suppliers</h2>
            <p>Manage supplier details.</p>
            <a href="suppliers.php">Open →</a>
        </div>

        <div class="card">
            <h2>User Accounts</h2>
            <p>Manage system users.</p>
            <a href="users.php">Open →</a>
        </div>
    </div>

</div>

<div class="footer">
    © 2026 Admin System — All Rights Reserved
</div>

</body>
</html>
