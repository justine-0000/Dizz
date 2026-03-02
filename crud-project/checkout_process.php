<?php
session_start();
include "config.php";

if (!isset($_SESSION['role']) || empty($_SESSION['cart']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: user_products.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Catch the new data from the checkout form
$address = mysqli_real_escape_string($conn, $_POST['address']);
$contact = mysqli_real_escape_string($conn, $_POST['contact_number']);

$conn->begin_transaction();

try {
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $qty_ordered = (int)$item['qty'];
        $product_id = (int)$product_id;

        // 1. Fetch current stock, name, AND price
        $check_sql = "SELECT stock, product_name, price FROM products WHERE id = $product_id";
        $res = $conn->query($check_sql);
        
        if ($res->num_rows === 0) {
            throw new Exception("Product not found.");
        }

        $product = $res->fetch_assoc();
        $p_name = mysqli_real_escape_string($conn, $product['product_name']);
        $unit_price = $product['price'];

        // 2. Check for sufficient stock
        if ($product['stock'] < $qty_ordered) {
            throw new Exception("Insufficient stock for " . $product['product_name']);
        }

        // 3. CALCULATE TOTAL PRICE
        $total_price = $unit_price * $qty_ordered;

        // 4. Updated INSERT including Total Price, Address, and Contact
        $order_sql = "INSERT INTO customer_orders (user_id, product_name, quantity, total_price, address, contact_number, status) 
                      VALUES ($user_id, '$p_name', $qty_ordered, $total_price, '$address', '$contact', 'Pending')";
        
        if (!$conn->query($order_sql)) {
            throw new Exception("Order insertion failed: " . $conn->error);
        }

        // 5. Update Product Stock
        $update_sql = "UPDATE products SET stock = stock - $qty_ordered WHERE id = $product_id";
        if (!$conn->query($update_sql)) {
            throw new Exception("Stock update failed: " . $conn->error);
        }
    }

    $conn->commit();
    $_SESSION['cart'] = []; // Clear the cart
    header("Location: user_products.php?msg=success");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='cart.php';</script>";
}
?>