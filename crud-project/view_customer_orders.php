<?php
session_start();
include "config.php";

// 1. SECURITY: Only Admin can see this
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: user_products.php");
    exit();
}

// 2. STATUS UPDATE LOGIC: Marks order as Delivered
if (isset($_GET['complete_id'])) {
    $order_id = (int)$_GET['complete_id'];
    $update_sql = "UPDATE customer_orders SET status = 'Delivered' WHERE id = $order_id";
    
    if ($conn->query($update_sql)) {
        header("Location: view_customer_orders.php?msg=Order Updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Customer Orders</title>
    <style>
        body { background: #0f172a; color: white; font-family: 'Segoe UI', sans-serif; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { color: #22c55e; margin: 0; }
        
        table { width: 100%; border-collapse: collapse; background: #020617; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5); }
        th { background: #1e293b; padding: 15px; text-align: left; color: #94a3b8; border-bottom: 2px solid #334155; font-size: 0.85rem; }
        td { padding: 15px; border-bottom: 1px solid #334155; vertical-align: top; }
        
        .cust-name { color: #22c55e; font-weight: bold; display: block; }
        .contact-info { color: #94a3b8; font-size: 0.85rem; display: block; margin-top: 4px; }
        .address-text { font-size: 0.85rem; color: #cbd5e1; max-width: 200px; line-height: 1.4; }
        
        /* New Style for Total Price */
        .price-val { color: #22c55e; font-weight: bold; font-size: 1rem; }
        
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .pending { background: rgba(234, 179, 8, 0.15); color: #eab308; border: 1px solid #eab308; }
        .delivered { background: rgba(34, 197, 94, 0.15); color: #22c55e; border: 1px solid #22c55e; }
        
        .cod-badge { background: #334155; color: #f8fafc; padding: 2px 6px; border-radius: 4px; font-size: 0.65rem; font-weight: bold; }

        .btn-complete { background: #22c55e; color: #020617; padding: 8px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 0.8rem; transition: 0.3s; display: inline-block; }
        .btn-complete:hover { background: #16a34a; transform: scale(1.05); }
        .done-text { color: #64748b; font-size: 0.85rem; font-style: italic; }

        .btn-back { color: #94a3b8; text-decoration: none; font-weight: bold; }
        .btn-back:hover { color: #22c55e; }
    </style>
</head>
<body>

<div class="header">
    <h1>📦 Customer Orders (COD)</h1>
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer & Contact</th>
            <th>Delivery Address</th>
            <th>Product Details</th>
            <th>Qty</th>
            <th>Total Amount</th> <th>Date Ordered</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Query to fetch orders and user names
        $sql = "SELECT co.*, u.fname 
                FROM customer_orders co 
                JOIN users u ON co.user_id = u.id 
                ORDER BY co.order_date DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $status_class = (strtolower($row['status']) == 'delivered') ? 'delivered' : 'pending';
                ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td>
                        <span class="cust-name"><?php echo htmlspecialchars(ucfirst($row['fname'])); ?></span>
                        <span class="contact-info">📞 <?php echo htmlspecialchars($row['contact_number']); ?></span>
                    </td>
                    <td>
                        <div class="address-text">📍 <?php echo htmlspecialchars($row['address']); ?></div>
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($row['product_name']); ?></strong><br>
                        <span class="cod-badge">COD PAYMENT</span>
                    </td>
                    <td><?php echo $row['quantity']; ?></td>
                    
                    <td>
                        <span class="price-val">₱<?php echo number_format($row['total_price'], 2); ?></span>
                    </td>

                    <td>
                        <div style="font-size: 0.85rem;">
                            <?php echo date('M d, Y', strtotime($row['order_date'])); ?><br>
                            <span style="color: #64748b;"><?php echo date('h:i A', strtotime($row['order_date'])); ?></span>
                        </div>
                    </td>
                    <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                    <td>
                        <?php if (strtolower($row['status']) == 'pending'): ?>
                            <a href="view_customer_orders.php?complete_id=<?php echo $row['id']; ?>" 
                               class="btn-complete" 
                               onclick="return confirm('Confirm that this COD order has been delivered?')">
                               Mark Delivered
                            </a>
                        <?php else: ?>
                            <span class="done-text">Completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center; padding:50px; color:#94a3b8;'>No customer orders found.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>