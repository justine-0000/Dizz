<?php
// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "vape_inventory";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "user";

    $checkEmail = "SELECT email FROM users WHERE email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        $message = "<p style='color: #ff0000;'>Email already registered!</p>";
    } else {
        $sql = "INSERT INTO users (fname, lname, email, password, role) VALUES ('$fname', '$lname', '$email', '$password', '$role')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "<p style='color: #000000; background: #ffffff; padding: 5px;'>Account created! <a href='login.php' style='color:#000;'>Login here</a></p>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dizpo | Create Account</title>
    <style>
        /* Black and White Theme */
        body {
            margin: 0; padding: 0;
            height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: #000; /* black background */
            font-family: 'Segoe UI', sans-serif;
            color: #fff; /* white text */
        }
        .login-card {
            background: #fff; /* white card */
            padding: 40px;
            width: 100%; max-width: 400px;
            border-radius: 15px;
            border: 1px solid #000;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            text-align: center;
            color: #000; /* text inside card is black */
        }
        h2 {
            margin-bottom: 25px;
            color: #000; /* black heading */
            font-size: 1.8rem;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            background: #000; /* black input */
            border: 1px solid #000; 
            color: #fff; /* white text in input */
            border-radius: 8px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #555; /* slightly lighter border on focus */
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #000; /* black button */
            color: #fff; /* white text */
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #333; /* dark gray hover */
        }
        .footer-text {
            margin-top: 20px;
            font-size: 0.85rem;
            color: #000; /* black footer text */
        }
        .footer-text a {
            color: #000; /* black link */
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>💨 Join Dizpo</h2>
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <div style="display: flex; gap: 10px;">
                <input type="text" name="fname" placeholder="First Name" required>
                <input type="text" name="lname" placeholder="Last Name" required>
            </div>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            
            <button type="submit">Create Account</button>
        </form>
        
        <div class="footer-text">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>

</body>
</html>
