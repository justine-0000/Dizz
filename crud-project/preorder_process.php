<?php
session_start();
$conn = new mysqli("localhost", "root", "", "vape_inventory");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $order_date = date("Y-m-d H:i:s");
    $status = "Pre-ordered";

    // Insert into orders table
    $sql = "INSERT INTO orders (user_id, product_id, order_date, status) 
            VALUES ('$user_id', '$product_id', '$order_date', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Pre-order successful!'); window.location.href='user_products.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: index.php");
}
?>