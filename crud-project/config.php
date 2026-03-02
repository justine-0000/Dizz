<?php
$conn = new mysqli("localhost", "root", "", "vape_inventory");
if ($conn->connect_error) {
    die("Connection failed");
}
?>
