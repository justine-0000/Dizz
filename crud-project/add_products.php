<?php
include "config.php";
session_start();

// SECURITY: Only Admin can add products
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: user_products.php");
    exit();
}

$message = "";

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $flavor = mysqli_real_escape_string($conn, $_POST['flavor']);
    $nicotine = mysqli_real_escape_string($conn, $_POST['nicotine_level']);
    $price = mysqli_real_escape_string($conn, $_POST['price']); // New Price Field
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $reorder = mysqli_real_escape_string($conn, $_POST['reorder_level']);
    $supplier = mysqli_real_escape_string($conn, $_POST['supplier_id']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . '_' . $_FILES['image']['name']; 
        $target = "uploads/" . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Updated SQL to include 'price'
            $sql = "INSERT INTO products (product_name, flavor, nicotine_level, price, stock, reorder_level, supplier_id, image) 
                    VALUES ('$name', '$flavor', '$nicotine', '$price', '$stock', '$reorder', '$supplier', '$imageName')";
            
            if ($conn->query($sql)) {
                $message = "<div class='alert success'>Product added successfully! <a href='inventory.php' style='color:white; text-decoration:underline;'>View Inventory</a></div>";
            } else {
                $message = "<div class='alert error'>Database Error: " . $conn->error . "</div>";
            }
        } else {
            $message = "<div class='alert error'>Failed to upload image. Please check if 'uploads' folder exists.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Add Product</title>
    <style>
        body { background: #0f172a; color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .form-card { background: #020617; padding: 40px; border-radius: 15px; border: 1px solid #334155; width: 100%; max-width: 500px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.5); }
        h2 { color: #22c55e; margin-top: 0; margin-bottom: 20px; text-align: center; }
        
        label { display: block; margin-top: 15px; color: #94a3b8; font-size: 0.9rem; }
        input, select { width: 100%; padding: 12px; margin-top: 5px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 8px; box-sizing: border-box; }
        input:focus, select:focus { border-color: #22c55e; outline: none; }
        
        /* Price Input Specific */
        .price-wrapper { position: relative; }
        .price-wrapper span { position: absolute; left: 12px; top: 15px; color: #22c55e; font-weight: bold; }
        .price-wrapper input { padding-left: 30px; }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 0.9rem; }
        .success { background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid #22c55e; }
        .error { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
        
        .btn-group { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px; }
        .btn-save { background: #22c55e; color: #020617; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .btn-cancel { background: transparent; color: #94a3b8; border: 1px solid #334155; padding: 12px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: bold; }
        
        .btn-save:hover { background: #16a34a; }
        .btn-cancel:hover { background: #1e293b; color: white; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Add New Stock</h2>
    <?php echo $message; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Product Identity</label>
        <input type="text" name="product_name" placeholder="e.g. Aegis Legend 2" required>
        
        <div style="display: flex; gap: 10px;">
            <div style="flex: 1.5;">
                <label>Flavor / Variant</label>
                <input type="text" name="flavor" placeholder="e.g. Menthol" required>
            </div>
            <div style="flex: 1;">
                <label>Nicotine (mg)</label>
                <input type="number" name="nicotine_level" placeholder="3" required>
            </div>
        </div>

        <label>Price (Selling Price)</label>
        <div class="price-wrapper">
            <span>₱</span>
            <input type="number" name="price" step="0.01" placeholder="0.00" required>
        </div>

        <div style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Initial Stock</label>
                <input type="number" name="stock" placeholder="100" required>
            </div>
            <div style="flex: 1;">
                <label>Reorder Level</label>
                <input type="number" name="reorder_level" placeholder="10" required>
            </div>
        </div>

        <label>Supplier</label>
        <select name="supplier_id" required>
            <option value="">-- Select Supplier --</option>
            <?php
            $suppliers = $conn->query("SELECT id, supplier_name FROM suppliers");
            while($s = $suppliers->fetch_assoc()) {
                echo "<option value='{$s['id']}'>{$s['supplier_name']}</option>";
            }
            ?>
        </select>

        <label>Product Image</label>
        <input type="file" name="image" accept="image/*" required>

        <div class="btn-group">
            <a href="inventory.php" class="btn-cancel">Back</a>
            <button type="submit" class="btn-save">Confirm Add</button>
        </div>
    </form>
</div>

</body>
</html>