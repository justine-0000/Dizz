<?php
session_start();
include "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: user_products.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch current details to get the existing image name
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (isset($_POST['update_product'])) {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $reorder = $_POST['reorder_level'];
    $flavor = $_POST['flavor'];
    $nicotine = $_POST['nicotine_level'];
    
    // Image Handling Logic
    $image_name = $product['image']; // Default to old image

    if (!empty($_FILES['new_image']['name'])) {
        $target_dir = "uploads/";
        $new_file_name = time() . "_" . basename($_FILES["new_image"]["name"]);
        $target_file = $target_dir . $new_file_name;

        if (move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)) {
            // Delete old image file if it exists
            if (file_exists("uploads/" . $product['image'])) {
                unlink("uploads/" . $product['image']);
            }
            $image_name = $new_file_name;
        }
    }

    $update_query = "UPDATE products SET product_name=?, price=?, stock=?, reorder_level=?, flavor=?, nicotine_level=?, image=? WHERE id=?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sdiisssi", $name, $price, $stock, $reorder, $flavor, $nicotine, $image_name, $id);

    if ($update_stmt->execute()) {
        header("Location: inventory.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | VapeCloud</title>
    <style>
        :root { --primary-green: #22c55e; --dark-bg: #0f172a; --card-bg: #020617; --border: #334155; --text-gray: #94a3b8; }
        body { background: var(--dark-bg); color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px 0; }
        .edit-container { background: var(--card-bg); border: 1px solid var(--border); padding: 30px; border-radius: 15px; width: 100%; max-width: 480px; }
        h2 { color: var(--primary-green); margin-top: 0; border-bottom: 1px solid var(--border); padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; color: var(--text-gray); font-size: 0.85rem; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; background: #0f172a; border: 1px solid var(--border); color: white; border-radius: 8px; box-sizing: border-box; }
        .current-img-preview { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 10px; }
        .btn-save { background: var(--primary-green); color: #020617; border: none; width: 100%; padding: 12px; font-weight: bold; border-radius: 8px; cursor: pointer; margin-top: 10px; }
        .btn-cancel { display: block; text-align: center; color: var(--text-gray); text-decoration: none; font-size: 0.9rem; margin-top: 15px; }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>Edit Product Details</h2>
    <form method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Current Image</label>
            <img src="uploads/<?php echo $product['image']; ?>" class="current-img-preview">
            <label>Change Product Image (Optional)</label>
            <input type="file" name="new_image" accept="image/*">
        </div>

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
        </div>

        <div class="form-group" style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Price (₱)</label>
                <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
            </div>
            <div style="flex: 1;">
                <label>Stock Quantity</label>
                <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Flavor</label>
            <input type="text" name="flavor" value="<?php echo htmlspecialchars($product['flavor']); ?>" required>
        </div>

        <div class="form-group" style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Nicotine (mg)</label>
                <input type="number" name="nicotine_level" value="<?php echo $product['nicotine_level']; ?>" required>
            </div>
            <div style="flex: 1;">
                <label>Reorder Level</label>
                <input type="number" name="reorder_level" value="<?php echo $product['reorder_level']; ?>" required>
            </div>
        </div>

        <button type="submit" name="update_product" class="btn-save">Update Product</button>
        <a href="inventory.php" class="btn-cancel">Cancel and Go Back</a>
    </form>
</div>

</body>
</html>