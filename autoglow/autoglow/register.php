<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: customer_dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (!$full_name || !$email || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, username, password, role) VALUES (?, ?, ?, ?, 'customer')");
            $stmt->execute([$full_name, $email, $email, $hash]);
            $success = 'Registration successful! You can now sign in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Nathan AutoGlow Prime</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="brand auth-brand">
            <span class="brand-icon"><i class="fa-solid fa-car-side"></i></span>
            <div>
                <strong>AutoGlow</strong>
                <small>CUSTOMER ACCOUNT</small>
            </div>
        </div>
        <h2>Create Account</h2>
        <p class="auth-sub">Register to track your wash queue and receipts.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?> <a href="login.php" style="color:#4ade80;font-weight:bold;">Sign in here</a></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <label>Full Name</label>
            <input type="text" name="full_name" required placeholder="Kwame Mensah">

            <label>Email Address</label>
            <input type="email" name="email" required placeholder="kwame@example.com">

            <label>Password</label>
            <input type="password" name="password" required placeholder="At least 6 characters">

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required placeholder="Repeat password">

            <button type="submit" class="btn-primary full-width">Register <i class="fa-solid fa-user-plus"></i></button>
        </form>
        <p class="auth-back">Already have an account? <a href="login.php">Sign In</a></p>
        <p class="auth-back"><a href="index.php">&larr; Back to Website</a></p>
    </div>
</body>
</html>
