<?php
session_start();
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// ADD SUPPLIER
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['supplier_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $conn->query("INSERT INTO suppliers (supplier_name, contact, address)
                  VALUES ('$name','$contact','$address')");
    header("Location: suppliers.php"); // Refresh to clear POST data
    exit();
}

// DELETE SUPPLIER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM suppliers WHERE id=$id");
    header("Location: suppliers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dizpo | Suppliers</title>
    <style>
        :root {
            --primary-green: #22c55e;
            --dark-bg: #0f172a;
            --card-bg: #020617;
            --border: #334155;
            --text-gray: #94a3b8;
            --danger: #ef4444;
        }

        body { 
            background: var(--dark-bg); 
            color: white; 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            padding: 20px 10% 40px 10%;
            margin: 0;
        }

        /* Back Button Style */
        .btn-back {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--primary-green);
        }

        h2 { 
            border-left: 5px solid var(--primary-green); 
            padding-left: 15px; 
            margin-bottom: 30px; 
        }

        /* Form Styling */
        .form-container {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border);
            margin-bottom: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input { 
            background: var(--dark-bg);
            border: 1px solid var(--border);
            color: white;
            padding: 10px; 
            border-radius: 6px;
            flex: 1;
            min-width: 200px;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-green);
        }

        .btn-add { 
            background: var(--primary-green); 
            color: #020617;
            border: none; 
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }

        /* Table Styling */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        th, td { 
            padding: 15px; 
            text-align: left; 
            border-bottom: 1px solid var(--border);
        }

        th { 
            background: #020617; 
            color: var(--primary-green);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .delete-link { 
            color: var(--danger); 
            text-decoration: none; 
            font-weight: bold;
            font-size: 0.9rem;
            padding: 5px 10px;
            border: 1px solid var(--danger);
            border-radius: 4px;
            transition: 0.3s;
        }

        .delete-link:hover {
            background: var(--danger);
            color: white;
        }
    </style>
</head>
<body>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

    <h2>💨 Vape Suppliers Management</h2>

    <form method="POST" class="form-container">
        <input type="text" name="supplier_name" placeholder="Supplier Name" required>
        <input type="text" name="contact" placeholder="Contact Number" required>
        <input type="text" name="address" placeholder="Business Address" required>
        <button type="submit" name="add" class="btn-add">Add Supplier</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Supplier Name</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM suppliers");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['supplier_name']}</td>
                        <td>{$row['contact']}</td>
                        <td>{$row['address']}</td>
                        <td>
                            <a href='?delete={$row['id']}' class='delete-link' onclick=\"return confirm('Are you sure you want to delete this supplier?')\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; color:var(--text-gray);'>No suppliers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>