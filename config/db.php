<?php
$conn = new mysqli("127.0.0.1", "root", "", "pocketmate", 3308);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
