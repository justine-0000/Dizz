<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | VapeCloud</title>

<style>
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    font-family: 'Segoe UI', sans-serif;
    color: #000000;
}

/* LOGIN CARD */
.login-card {
    background: #ffffff;
    padding: 40px;
    width: 100%;
    max-width: 360px;
    border-radius: 12px;
    border: 1px solid #000000;
    text-align: center;
}

/* LOGO */
.logo {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 25px;
}

.logo img {
    height: 55px;
    margin-bottom: 10px;
}

.logo span {
    font-size: 1.4rem;
    font-weight: bold;
}

/* INPUTS */
input {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    background: #ffffff;
    border: 1px solid #000000;
    color: #000000;
    border-radius: 6px;
    box-sizing: border-box;
}

input:focus {
    outline: none;
    border: 2px solid #000000;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #000000;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
}

button:hover {
    background: #333333;
}

/* FOOTER TEXT */
.footer-text {
    margin-top: 20px;
    font-size: 0.9rem;
    color: #444;
}

.footer-text a {
    color: #000000;
    font-weight: bold;
    text-decoration: none;
}

.footer-text a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="login-card">
    <form method="POST" action="login_process.php">

        <div class="logo">
            <img src="uploads/dsp-removebg-preview.png" alt="Logo">
            <span>VapeCloud</span>
        </div>

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <div class="footer-text">
        Don’t have an account?
        <a href="register.php">Create one</a>
    </div>
</div>

</body>
</html>
