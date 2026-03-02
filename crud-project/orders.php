<?php
session_start();
include "config.php";

// Restrict access to Admins/Staff only
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff')) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dizpo | Supplier Orders</title>
    <style>
        :root {
            --primary-green: #22c55e;
            --dark-bg: #0f172a;
            --card-bg: #020617;
            --border: #334155;
            --text-gray: #94a3b8;
            --warning-orange: #f59e0b;
        }

        body { 
            background: var(--dark-bg); 
            color: white; 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            padding: 20px 10% 40px 10%;
            margin: 0;
        }

        /* Back Button Style */
        .btn-back {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--primary-green);
        }

        h2 { 
            border-left: 5px solid var(--primary-green); 
            padding-left: 15px; 
            margin-bottom: 30px; 
        }

        /* Table Styling */
        .table-container {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            text-align: left;
        }

        th, td { 
            padding: 16px; 
            border-bottom: 1px solid var(--border);
        }

        th { 
            background: #020617; 
            color: var(--primary-green);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            font-weight: bold;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
            border: 1px solid var(--warning-orange);
        }

        .status-completed {
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
        }

        .qty-text {
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            color: #e2e8f0;
        }
    </style>
</head>
<body>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

    <h2>📦 Supplier Purchase Orders</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product Item</th>
                    <th>Supplier Name</th>
                    <th>Quantity</th>
                    <th>Order Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "
                    SELECT p.product_name, s.supplier_name, o.quantity, o.order_date, o.status
                    FROM orders o
                    JOIN products p ON o.product_id = p.id
                    JOIN suppliers s ON o.supplier_id = s.id
                    ORDER BY o.order_date DESC
                ";

                $r = $conn->query($sql);

                if ($r && $r->num_rows > 0) {
                    while ($row = $r->fetch_assoc()) {
                        // Determine class for status badge
                        $statusClass = (strtolower($row['status']) == 'pending') ? 'status-pending' : 'status-completed';
                        
                        echo "<tr>
                            <td style='font-weight: 500;'>{$row['product_name']}</td>
                            <td>{$row['supplier_name']}</td>
                            <td class='qty-text'>{$row['quantity']} units</td>
                            <td style='color: var(--text-gray);'>{$row['order_date']}</td>
                            <td>
                                <span class='status-badge {$statusClass}'>
                                    {$row['status']}
                                </span>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; color:var(--text-gray); padding: 40px;'>No active supplier orders found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>