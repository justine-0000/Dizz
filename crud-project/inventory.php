<?php
include "config.php";
session_start();

// --- SECURITY: ADMIN ACCESS ONLY ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// --- DELETE PRODUCT LOGIC ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get the image name to delete the file from the folder
    $image_query = $conn->query("SELECT image FROM products WHERE id = $id");
    $img_data = $image_query->fetch_assoc();
    
    if ($img_data && !empty($img_data['image'])) {
        $file_path = "uploads/" . $img_data['image'];
        if (file_exists($file_path)) {
            unlink($file_path); 
        }
    }

    // Delete record from database
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: inventory.php"); 
    exit();
}

// --- BACKGROUND AUTO-ORDER LOGIC ---
$products_check = $conn->query("SELECT * FROM products");
while ($p = $products_check->fetch_assoc()) {
    if ($p['stock'] <= $p['reorder_level']) {
        $check = $conn->query("SELECT * FROM orders WHERE product_id={$p['id']} AND status='Pending'");
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO orders (product_id, supplier_id, quantity, order_date, status) 
                          VALUES ({$p['id']}, {$p['supplier_id']}, 50, CURDATE(), 'Pending')");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dizpo | Inventory Management</title>
    <style>
        :root {
            --primary-green: #22c55e;
            --dark-bg: #0f172a;
            --card-bg: #020617;
            --border: #334155;
            --text-gray: #94a3b8;
            --danger-red: #ef4444;
        }

        body {
            margin: 0;
            background: var(--dark-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            padding: 20px 10% 40px 10%;
        }

        .btn-back {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn-back:hover { color: var(--primary-green); }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 20px;
        }

        h2 { border-left: 5px solid var(--primary-green); padding-left: 15px; margin: 0; font-size: 1.8rem; }

        .btn-add {
            background: var(--primary-green);
            color: #020617;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-add:hover { background: #16a34a; transform: translateY(-2px); }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover { 
            transform: translateY(-8px); 
            border-color: var(--primary-green);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .img-container {
            width: 100%;
            height: 200px;
            background: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .img-container img { width: 100%; height: 100%; object-fit: cover; }

        .card-content { padding: 20px; flex-grow: 1; }
        .card-content h3 { margin: 0 0 5px 0; color: var(--primary-green); font-size: 1.25rem; }
        
        .price-text { 
            font-size: 1.1rem; 
            font-weight: bold; 
            color: white; 
            margin-bottom: 15px; 
            display: block; 
        }

        .info-row { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.9rem; }
        .label { color: var(--text-gray); }

        .stock-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary-green);
            margin-top: 15px;
        }

        .low-stock { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

        .card-footer {
            padding: 15px 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0,0,0,0.2);
        }

        .btn-edit {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: bold;
            font-size: 0.85rem;
        }

        .btn-delete {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }

        .btn-delete:hover { color: var(--danger-red); }

        @media (max-width: 600px) {
            body { padding: 20px 5%; }
            .header-flex { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

    <div class="header-flex">
        <h2>Vape Product Inventory</h2>
        <a href="add_product.php" class="btn-add">+ Add New Product</a>
    </div>

    <div class="product-grid">
        <?php
        $r = $conn->query("SELECT * FROM products ORDER BY id DESC");
        
        if ($r->num_rows > 0) {
            while ($row = $r->fetch_assoc()) {
                $isLow = ($row['stock'] <= $row['reorder_level']);
                $stockClass = $isLow ? 'low-stock' : '';
                $statusText = $isLow ? 'Low Stock' : 'In Stock';
                ?>
                
                <div class="product-card">
                    <div class="img-container">
                        <img src="uploads/<?php echo $row['image']; ?>" 
                             onerror="this.src='https://via.placeholder.com/300x200?text=No+Image+Found'">
                    </div>
                    
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
                        <span class="price-text">₱<?php echo number_format($row['price'], 2); ?></span>
                        
                        <div class="info-row">
                            <span class="label">Flavor:</span>
                            <span><?php echo htmlspecialchars($row['flavor']); ?></span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Nicotine:</span>
                            <span><?php echo htmlspecialchars($row['nicotine_level']); ?>mg</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Supplier ID:</span>
                            <span>#<?php echo $row['supplier_id']; ?></span>
                        </div>

                        <div style="text-align: center;">
                            <span class="stock-badge <?php echo $stockClass; ?>">
                                <?php echo $row['stock']; ?> Units (<?php echo $statusText; ?>)
                            </span>
                        </div>
                    </div>

                    <div class="card-footer">
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit Details</a>
                        <a href="?delete=<?php echo $row['id']; ?>" 
                           class="btn-delete" 
                           onclick="return confirm('Delete this product and its image?')">
                           Remove
                        </a>
                    </div>
                </div>

                <?php
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align: center; color: var(--text-gray);'>No products found.</p>";
        }
        ?>
    </div>

</body>
</html>