<?php
session_start();
include "config.php";

// --- SECURITY: USER ACCESS CONTROL ---
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// --- ADD TO CART LOGIC ---
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price']; // New: Get price from form
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty'] += 1;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $product_name,
            'price' => $product_price, // New: Store price in session
            'qty' => 1
        ];
    }
    $alert_msg = "Successfully added " . htmlspecialchars($product_name) . " to your cart!";
}

$cart_count = array_sum(array_column($_SESSION['cart'], 'qty'));
$displayName = isset($_SESSION['fname']) ? $_SESSION['fname'] : 'Valued Customer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dizpo | Premium Shop</title>
   <style>
    :root {
        --primary-green: #ffffff; /* changed from green to white */
        --dark-bg: #000000;       /* black background */
        --card-bg: #111111;       /* dark gray card */
        --border: #444444;        /* gray border */
        --text-gray: #aaaaaa;     /* light gray text */
        --danger-red: #ff5555;    /* red for out of stock (keep for warning) */
    }

    body {
        margin: 0;
        background: var(--dark-bg);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--primary-green);
    }

    .navbar {
        background: var(--card-bg);
        padding: 15px 8%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .logo { 
        font-size: 1.5rem; 
        font-weight: bold; 
        color: var(--primary-green); 
        text-decoration: none; 
    }

    .nav-tools { 
        display: flex; 
        align-items: center; 
        gap: 25px; 
    }

    .cart-icon {
        text-decoration: none;
        color: var(--primary-green);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cart-badge {
        background: #888888; /* gray badge */
        color: var(--dark-bg);
        font-size: 0.75rem;
        font-weight: bold;
        padding: 2px 7px;
        border-radius: 50%;
    }

    .logout-btn {
        background: #555555; /* dark gray button */
        color: var(--primary-green);
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .welcome-banner { 
        padding: 40px 8% 20px 8%; 
    }

    .welcome-banner h2 { 
        margin: 0; 
        font-size: 2rem; 
        color: var(--primary-green);
    }

    .welcome-banner p { 
        color: var(--text-gray); 
        margin-top: 5px; 
    }

    .product-container {
        padding: 20px 8% 60px 8%;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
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
        transform: translateY(-10px);
        border-color: var(--primary-green);
        box-shadow: 0 15px 30px rgba(255,255,255,0.1);
    }

    .img-holder { width: 100%; height: 220px; background: #222222; }
    .img-holder img { width: 100%; height: 100%; object-fit: cover; }

    .card-details { padding: 20px; flex-grow: 1; text-align: center; }
    .card-details h3 { color: var(--primary-green); margin: 0 0 5px 0; }
    .price-tag { color: var(--primary-green); font-size: 1.4rem; font-weight: bold; margin-bottom: 10px; }
    .card-details .spec { color: var(--text-gray); font-size: 0.9rem; margin-bottom: 5px; }
    
    .stock-level {
        font-size: 0.8rem;
        margin-top: 10px;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-block;
        background: rgba(255,255,255,0.05);
    }
    .in-stock { color: var(--primary-green); }
    .low-stock { color: #dddd00; } /* yellow for low stock */
    .out-stock { color: var(--danger-red); }

    .btn-add-cart {
        background: var(--primary-green);
        color: var(--dark-bg);
        border: none;
        width: 100%;
        padding: 15px;
        font-weight: bold;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-add-cart:hover { background: #cccccc; color: var(--dark-bg); }
    .btn-sold-out { background: #333333; color: #aaaaaa; cursor: not-allowed; }

    .alert {
        margin: 20px 8%;
        padding: 15px;
        background: rgba(255,255,255,0.1);
        color: var(--primary-green);
        border: 1px solid var(--primary-green);
        border-radius: 8px;
        text-align: center;
    }
</style>

</head>
<body>

    <nav class="navbar">
        <a href="#" class="logo">💨 Dizpo</a>
        <div class="nav-tools">
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="dashboard.php" style="color: var(--text-gray); text-decoration: none; font-size: 0.9rem;">Admin Panel</a>
            <?php } ?>
            
            <a href="cart.php" class="cart-icon">
                🛒 My Cart <span class="cart-badge"><?php echo $cart_count; ?></span>
            </a>
            <a href="my_orders.php" style="color: white; text-decoration: none; font-weight: 500;">My History</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="welcome-banner">
        <h2>Hi, <?php echo htmlspecialchars(ucfirst($displayName)); ?>!</h2>
        <p>Explore our latest premium collection.</p>
    </div>

    <?php if (isset($alert_msg)) { echo "<div class='alert'>$alert_msg</div>"; } ?>

    <div class="product-container">
        <?php
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $stock = $row['stock'];
                $isOutOfStock = ($stock <= 0);
                
                if ($isOutOfStock) {
                    $stockText = "Out of Stock";
                    $stockClass = "out-stock";
                } elseif ($stock < 10) {
                    $stockText = "Only $stock left!";
                    $stockClass = "low-stock";
                } else {
                    $stockText = "In Stock";
                    $stockClass = "in-stock";
                }
                ?>
                <div class="product-card">
                    <div class="img-holder">
                        <img src="uploads/<?php echo $row['image']; ?>" 
                             onerror="this.src='https://via.placeholder.com/300x220?text=VapeCloud'">
                    </div>
                    <div class="card-details">
                        <div class="price-tag">₱<?php echo number_format($row['price'], 2); ?></div>
                        <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
                        <p class="spec">Flavor: <?php echo htmlspecialchars($row['flavor']); ?></p>
                        <p class="spec">Nicotine: <?php echo htmlspecialchars($row['nicotine_level']); ?>mg</p>
                        
                        <p class="stock-level <?php echo $stockClass; ?>">
                            ● <?php echo $stockText; ?>
                        </p>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['product_name']); ?>">
                        <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                        
                        <?php if ($isOutOfStock): ?>
                            <button type="button" class="btn-add-cart btn-sold-out">Sold Out</button>
                        <?php else: ?>
                            <button type="submit" name="add_to_cart" class="btn-add-cart">Add to Cart</button>
                        <?php endif; ?>
                    </form>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center; width:100%; color:var(--text-gray);'>No products available.</p>";
        }
        ?>
    </div>

</body>
</html>