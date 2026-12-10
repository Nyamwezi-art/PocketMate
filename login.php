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
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PocketMate · Sign in</title><link rel="stylesheet" href="assets/css/app-theme.css"><style>body{min-height:100vh;display:grid;place-items:center;padding:24px;background:linear-gradient(145deg,#eef6f0,#f5f8f5)}.login{width:min(430px,100%);background:#fff;border:1px solid #e1ebe4;border-radius:21px;padding:34px;box-shadow:0 24px 70px #1a483516}.mark{width:48px;height:48px;display:grid;place-items:center;border-radius:15px;background:#e7f3eb;color:#2c775b;font-weight:900;font-size:19px;margin-bottom:22px}.eyebrow{color:#2c775b;font-size:11px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase}.login h1{font-size:29px;letter-spacing:-.8px;margin:6px 0}.muted{color:#718078;margin:0 0 23px}.field{display:grid;gap:7px;margin:14px 0}.field label{font-size:13px;font-weight:700}.field input{width:100%}.submit{width:100%;padding:12px;margin-top:8px}.alert{color:#a33b3b;background:#fff0ef;border-radius:9px;padding:10px 12px;margin-bottom:12px}.foot{font-size:12px;color:#718078;margin-top:22px}</style></head><body><main class="login"><div class="mark">PM</div><p class="eyebrow">Personal finance</p><h1>Your money, in focus</h1><p class="muted">Sign in to review your balance and budget.</p><?php if($error!==''): ?><div class="alert" role="alert"><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?><form method="POST" autocomplete="on"><div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" placeholder="you@example.com" autocomplete="username" required></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" placeholder="Your password" autocomplete="current-password" required></div><button class="submit" name="login">Sign in</button></form><p class="foot">PocketMate · Make each money decision count</p></main></body></html>
