<?php
session_start();
include "config.php";

// Security: Must be logged in
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dizpo | My Orders</title>
<style>
    body { 
        background: #000000;        /* black background */
        color: #ffffff;             /* white text */
        font-family: 'Segoe UI', sans-serif; 
        padding: 40px 8%; 
        margin: 0;
    }

    .header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 30px; 
        border-bottom: 1px solid #333333;   /* gray border */
        padding-bottom: 20px; 
    }

    h1 { 
        color: #ffffff;                   /* white text for heading */
        margin: 0; 
    }

    .order-table { 
        width: 100%; 
        border-collapse: collapse; 
        background: #111111;              /* dark gray table background */
        border-radius: 12px; 
        overflow: hidden; 
    }

    th { 
        background: #222222;              /* header darker gray */
        padding: 15px; 
        text-align: left; 
        color: #aaaaaa;                   /* light gray text */
        font-size: 0.9rem; 
    }

    td { 
        padding: 15px; 
        border-bottom: 1px solid #333333; 
        color: #ffffff;                   /* white text */
    }

    .status { 
        padding: 5px 12px; 
        border-radius: 20px; 
        font-size: 0.8rem; 
        font-weight: bold; 
        text-transform: uppercase; 
    }
    .status-pending { 
        background: rgba(255,255,255,0.1);  /* light gray background */
        color: #ffffff;                     /* white text */
    }
    .status-delivered { 
        background: rgba(255,255,255,0.2);  /* slightly brighter gray */
        color: #ffffff;                     /* white text */
    }

    .btn-back { 
        color: #aaaaaa; 
        text-decoration: none; 
        transition: 0.3s; 
    }
    .btn-back:hover { 
        color: #ffffff; 
    }

    .no-orders { 
        text-align: center; 
        padding: 50px; 
        color: #aaaaaa; 
    }
</style>

</head>
<body>

<div class="header">
    <h1>📝 My Order History</h1>
    <a href="user_products.php" class="btn-back">← Back to Shop</a>
</div>

<table class="order-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Purchase Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Only select orders belonging to the logged-in user
        $sql = "SELECT * FROM customer_orders WHERE user_id = $user_id ORDER BY order_date DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $statusClass = ($row['status'] == 'Delivered') ? 'status-delivered' : 'status-pending';
                echo "<tr>
                        <td>#{$row['id']}</td>
                        <td><strong>{$row['product_name']}</strong></td>
                        <td>{$row['quantity']}</td>
                        <td>" . date('M d, Y', strtotime($row['order_date'])) . "</td>
                        <td><span class='status $statusClass'>{$row['status']}</span></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='no-orders'>You haven't placed any orders yet.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>