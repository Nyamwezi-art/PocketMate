<?php
session_start();
require_once __DIR__ . "/config/db.php";
$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, (string)$user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: dashboard.php');
        exit();
    }
    $error = 'Invalid email or password.';
}
?>

<h2>Login</h2>
<form method="POST" autocomplete="on">
    <input type="email" name="email" placeholder="Email" autocomplete="username" required><br><br>
    <input type="password" name="password" placeholder="Password" autocomplete="current-password" required><br><br>
    <button name="login">Login</button>
</form>
<p style="color:red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
