<?php
session_start();
include "config.php";

if (!isset($_SESSION['role']) || empty($_SESSION['cart'])) {
    header("Location: user_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VapeCloud | Delivery Details</title>
    <style>
        body { background: #0f172a; color: white; font-family: 'Segoe UI', sans-serif; padding: 40px 10%; }
        .checkout-container { max-width: 500px; margin: 0 auto; background: #020617; padding: 30px; border-radius: 12px; border: 1px solid #334155; }
        h2 { color: #22c55e; margin-top: 0; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #94a3b8; }
        input, textarea { width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 6px; box-sizing: border-box; }
        .readonly-box { background: #1e293b; color: #22c55e; font-weight: bold; border: 1px dashed #22c55e; }
        .btn-confirm { background: #22c55e; color: #020617; width: 100%; border: none; padding: 15px; border-radius: 8px; font-weight: bold; font-size: 1rem; cursor: pointer; }
        .btn-confirm:hover { background: #16a34a; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Delivery Details</h2>
    <p style="color: #94a3b8; font-size: 0.9rem;">Please provide your information for Cash on Delivery.</p>
    
    <form action="checkout_process.php" method="POST">
        <div class="form-group">
            <label>Full Delivery Address</label>
            <textarea name="address" rows="3" placeholder="House No., Street, Brgy, City" required></textarea>
        </div>

        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact_number" placeholder="09xxxxxxxxx" required>
        </div>

        <div class="form-group">
            <label>Payment Method</label>
            <input type="text" value="Cash on Delivery (COD)" class="readonly-box" readonly>
        </div>

        <button type="submit" class="btn-confirm">Confirm Order & Place Order</button>
        <p style="text-align: center; margin-top: 15px;">
            <a href="cart.php" style="color: #94a3b8; text-decoration: none; font-size: 0.8rem;">← Back to Cart</a>
        </p>
    </form>
</div>

</body>
</html>