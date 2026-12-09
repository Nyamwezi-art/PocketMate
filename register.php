<?php
include __DIR__ . "/config/db.php";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("
        INSERT INTO users (name, email, password)
        VALUES ('$name', '$email', '$password')
    ");

    header("Location: login.php");
    exit();
}
?>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button name="register">Create Account</button>
</form>