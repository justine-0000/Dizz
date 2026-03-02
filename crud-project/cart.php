<?php
session_start();
include "config.php";

// Redirect if not logged in
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Handle Quantity Updates
if (isset($_POST['update_qty'])) {
    $id = $_POST['product_id'];
    $new_qty = (int)$_POST['qty'];
    
    if ($new_qty > 0) {
        $_SESSION['cart'][$id]['qty'] = $new_qty;
    } else {
        unset($_SESSION['cart'][$id]);
    }
}

// Handle Removing Item
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Handle Clear Cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}

$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VapeCloud | Your Cart</title>
 <style>
    body { 
        background: #000000;   /* black background */
        color: #ffffff;        /* white text */
        font-family: 'Segoe UI', sans-serif; 
        margin: 0; 
        padding: 40px 10%; 
    }

    .cart-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        border-bottom: 2px solid #333333; 
        padding-bottom: 20px; 
        margin-bottom: 30px; 
    }
    .cart-header h1 { 
        color: #ffffff; 
        margin: 0; 
    }
    
    table { 
        width: 100%; 
        border-collapse: collapse; 
        background: #111111;    /* dark gray card background */
        border-radius: 10px; 
        overflow: hidden; 
    }
    th { 
        background: #222222;    /* header darker gray */
        padding: 15px; 
        text-align: left; 
        color: #aaaaaa;         /* light gray text */
    }
    td { 
        padding: 20px; 
        border-bottom: 1px solid #333333; 
    }
    
    .qty-input { 
        background: #000000; 
        border: 1px solid #333333; 
        color: #ffffff; 
        padding: 5px; 
        width: 60px; 
        border-radius: 5px; 
        text-align: center; 
    }
    .btn-update { 
        background: #333333; 
        color: #ffffff; 
        border: none; 
        padding: 6px 12px; 
        border-radius: 5px; 
        cursor: pointer; 
        transition: 0.2s;
    }
    .btn-update:hover { 
        background: #555555; 
    }

    .btn-remove { 
        color: #ff5555;      /* red for remove */
        text-decoration: none; 
        font-size: 0.9rem; 
    }
    
    .total-section { 
        background: #222222; 
        padding: 20px; 
        border-radius: 10px; 
        margin-top: 20px; 
        text-align: right; 
    }
    .total-row { 
        display: flex; 
        justify-content: flex-end; 
        gap: 20px; 
        font-size: 1.2rem; 
    }
    .grand-total-val { 
        color: #ffffff; 
        font-weight: bold; 
        font-size: 1.5rem; 
    }

    .cart-footer { 
        margin-top: 30px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .btn-back { 
        color: #aaaaaa; 
        text-decoration: none; 
    }
    .btn-checkout { 
        background: #ffffff; 
        color: #000000; 
        padding: 15px 40px; 
        border-radius: 8px; 
        text-decoration: none; 
        font-weight: bold; 
        font-size: 1.1rem; 
        transition: 0.3s; 
    }
    .btn-checkout:hover { 
        background: #cccccc; 
        transform: scale(1.05); 
    }

    .empty-msg { 
        text-align: center; 
        padding: 50px; 
        color: #aaaaaa; 
    }
</style>

</head>
<body>

<div class="cart-header">
    <h1>🛒 Your Shopping Cart</h1>
    <a href="user_products.php" class="btn-back">← Continue Shopping</a>
</div>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="empty-msg">
        <h2>Your cart is empty.</h2>
        <p>Go back to the shop to add some premium gear!</p>
        <br>
        <a href="user_products.php" class="btn-checkout" style="padding: 10px 20px;">Browse Products</a>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['cart'] as $id => $item): 
                $subtotal = $item['price'] * $item['qty'];
                $grand_total += $subtotal;
            ?>
            <tr>
                <td>
                    <strong style="color: #22c55e;"><?php echo htmlspecialchars($item['name']); ?></strong>
                </td>
                <td>₱<?php echo number_format($item['price'], 2); ?></td>
                <td>
                    <form method="POST" style="display: flex; gap: 10px;">
                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                        <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="1" class="qty-input">
                        <button type="submit" name="update_qty" class="btn-update">Update</button>
                    </form>
                </td>
                <td><strong>₱<?php echo number_format($subtotal, 2); ?></strong></td>
                <td>
                    <a href="cart.php?remove=<?php echo $id; ?>" class="btn-remove">Remove</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Total Amount to Pay (COD):</span>
            <span class="grand-total-val">₱<?php echo number_format($grand_total, 2); ?></span>
        </div>
    </div>

    <div class="cart-footer">
        <a href="cart.php?clear=1" style="color: #ef4444; text-decoration: none;" onclick="return confirm('Clear entire cart?')">Clear All Items</a>
        <a href="checkout.php" class="btn-checkout">Proceed to Delivery Details</a>
    </div>
<?php endif; ?>

</body>
</html>