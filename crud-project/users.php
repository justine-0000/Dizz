<?php
session_start();
include "config.php";

// Restrict access to Admins only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// ADD USER
if (isset($_POST['add'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $conn->query("INSERT INTO users (fname, lname, email, password, role)
                  VALUES ('$fname', '$lname', '$email', '$password', '$role')");
    header("Location: users.php");
    exit();
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevent admin from deleting themselves (optional but recommended)
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dizpo | User Management</title>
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
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--border);
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-size: 0.8rem;
            color: var(--text-gray);
        }

        input, select { 
            background: var(--dark-bg);
            border: 1px solid var(--border);
            color: white;
            padding: 10px; 
            border-radius: 6px;
            width: 100%;
            box-sizing: border-box;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-green);
        }

        .btn-add { 
            background: var(--primary-green); 
            color: #020617;
            border: none; 
            padding: 11px;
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

        .role-badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.1);
        }

        .role-admin { color: #8b5cf6; background: rgba(139, 92, 246, 0.1); }
        .role-staff { color: #0ea5e9; background: rgba(14, 165, 233, 0.1); }
        .role-user { color: var(--text-gray); }

        .delete-link { 
            color: var(--danger); 
            text-decoration: none; 
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .delete-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

    <h2>👤 User Management</h2>

    <form method="POST" class="form-container">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="fname" placeholder="John" required>
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lname" placeholder="Doe" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="john@vapecloud.com" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <div class="form-group">
            <label>Assign Role</label>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
                <option value="user">User</option>
            </select>
        </div>
        <button type="submit" name="add" class="btn-add">Add User</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
            while ($row = $result->fetch_assoc()) {
                $roleClass = "role-" . strtolower($row['role']);
                echo "<tr>
                    <td style='font-weight: 500;'>{$row['fname']} {$row['lname']}</td>
                    <td style='color: var(--text-gray);'>{$row['email']}</td>
                    <td><span class='role-badge {$roleClass}'>{$row['role']}</span></td>
                    <td>
                        <a href='?delete={$row['id']}' class='delete-link' onclick=\"return confirm('Delete this user account?')\">Remove</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>