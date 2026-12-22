<?php
require_once 'config/db.php';

$newPassword = 'admin123'; // Change this if you want a different password
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

try {
    // Check if admin account already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin' OR email = 'admin@autoglow.com' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch();

    if ($admin) {
        $update = $pdo->prepare("UPDATE users SET username = 'admin', email = 'admin@autoglow.com', password = ?, role = 'admin' WHERE id = ?");
        $update->execute([$hash, $admin['id']]);
        $heading = "Admin account updated successfully!";
    } else {
        $insert = $pdo->prepare("INSERT INTO users (full_name, email, username, password, role) VALUES ('System Admin', 'admin@autoglow.com', 'admin', ?, 'admin')");
        $insert->execute([$hash]);
        $heading = "Admin account created successfully!";
    }
} catch (PDOException $e) {
    die("<h2>Error resetting admin:</h2><p>" . htmlspecialchars($e->getMessage()) . "</p>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin — Nathan AutoGlow Prime</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <h2><?= htmlspecialchars($heading) ?></h2>
        <div style="margin:18px 0; font-size:14px; line-height:1.9; background:#0f1116; padding:14px; border-radius:8px;">
            <div><strong>Username:</strong> admin</div>
            <div><strong>Email:</strong> admin@autoglow.com</div>
            <div><strong>Password:</strong> <?= htmlspecialchars($newPassword) ?></div>
        </div>
        <a href="login.php" class="btn-primary full-width" style="text-align:center;">Go to Login Page &rarr;</a>
        <div class="alert error" style="margin-top:16px;"><strong>Important:</strong> Delete <code>reset_admin.php</code> after you log in for security.</div>
    </div>
</body>
</html>
