<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VapeCloud | Our Products</title>
    <style>
        :root {
            --primary-green: #22c55e;
            --dark-bg: #0f172a;
            --card-bg: #020617;
            --border: #334155;
            --text-gray: #94a3b8;
        }

        body {
            margin: 0;
            background: var(--dark-bg);
            font-family: 'Segoe UI', sans-serif;
            color: white;
            padding: 40px 10%;
        }

        .nav-back {
            margin-bottom: 30px;
        }

        .nav-back a {
            color: var(--text-gray);
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-back a:hover { color: var(--primary-green); }

        h2 { 
            border-left: 5px solid var(--primary-green); 
            padding-left: 15px; 
            margin-bottom: 40px; 
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
        }

        .product-card:hover { 
            transform: translateY(-10px); 
            border-color: var(--primary-green); 
        }

        .img-container {
            width: 100%;
            height: 220px;
            background: #1e293b;
            overflow: hidden;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-content { padding: 20px; text-align: center; }
        
        .card-content h3 { 
            margin: 0 0 10px 0; 
            color: var(--primary-green); 
        }

        .flavor-text {
            color: var(--text-gray);
            font-style: italic;
            margin-bottom: 15px;
            display: block;
        }

        .nic-badge {
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary-green);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .out-of-stock {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 10px;
            display: block;
        }
    </style>
</head>
<body>

    <div class="nav-back">
        <a href="index.php">← Back to Home</a>
    </div>

    <h2>Available Collection</h2>

    <div class="product-grid">
        <?php
        $r = $conn->query("SELECT * FROM products");
        while ($row = $r->fetch_assoc()) {
            $stockStatus = ($row['stock'] <= 0) ? "<span class='out-of-stock'>Temporarily Out of Stock</span>" : "";
            
            echo "
            <div class='product-card'>
                <div class='img-container'>
                    <img src='uploads/{$row['image']}' onerror=\"this.src='https://via.placeholder.com/300x220?text=VapeCloud'\">
                </div>
                <div class='card-content'>
                    <h3>{$row['product_name']}</h3>
                    <span class='flavor-text'>{$row['flavor']}</span>
                    <div>
                        <span class='nic-badge'>{$row['nicotine_level']}mg Nicotine</span>
                    </div>
                    $stockStatus
                </div>
            </div>";
        }
        ?>
    </div>

</body>
</html>