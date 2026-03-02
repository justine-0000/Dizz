<?php
session_start();
include "config.php";

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {

        // Set all necessary session variables
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fname'] = $user['fname']; // Added this so your dashboard works correctly

        // Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: user_products.php");
        }
        exit();
        
    } else {
        // Javascript Popup for wrong password
        echo "<script>
                alert('Incorrect password. Please try again.');
                window.location.href='login.php';
              </script>";
    }
} else {
    // Javascript Popup for user not found
    echo "<script>
            alert('No account found with that email.');
            window.location.href='login.php';
          </script>";
}
?>