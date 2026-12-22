<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: customer_dashboard.php');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Please enter both email/username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];

            if ($user['role'] === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                header('Location: admin.php');
            } else {
                header('Location: customer_dashboard.php');
            }
            exit;
        } else {
            $error = 'Invalid login credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Nathan AutoGlow Prime</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="brand auth-brand">
            <span class="brand-icon"><i class="fa-solid fa-car-side"></i></span>
            <div>
                <strong>AutoGlow</strong>
                <small>SIGN IN PORTAL</small>
            </div>
        </div>
        <h2>Sign In</h2>
        <p class="auth-sub">Customers and admins sign in here.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label>Email or Username</label>
            <input type="text" name="username" required placeholder="admin or email@example.com">

            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">

            <button type="submit" class="btn-primary full-width">Sign In <i class="fa-solid fa-right-to-bracket"></i></button>
        </form>
        <p class="auth-back">New customer? <a href="register.php">Create an account</a></p>
        <p class="auth-back"><a href="index.php">&larr; Back to Website</a></p>
        <p class="auth-hint">Default admin: <strong>admin</strong> / <strong>admin123</strong></p>
    </div>
</body>
</html>
