<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT bk.*, b.bay_name 
    FROM bookings bk 
    JOIN bays b ON bk.bay_id = b.id 
    WHERE bk.user_id = ? OR bk.customer_email = ?
    ORDER BY bk.created_at DESC
");
$stmt->execute([$_SESSION['user_id'], $_SESSION['email']]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings — Nathan AutoGlow Prime</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-body">
    <header class="navbar">
        <div class="brand">
            <span class="brand-icon"><i class="fa-solid fa-car-side"></i></span>
            <div>
                <strong>AutoGlow</strong>
                <small>CUSTOMER PORTAL</small>
            </div>
        </div>
        <nav class="nav-links">
            <a href="index.php"><i class="fa-solid fa-globe"></i> Book Wash</a>
            <span class="admin-user"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </nav>
    </header>

    <main class="admin-container">
        <section class="panel">
            <h2>My Wash Bookings & Receipts</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Vehicle</th>
                            <th>Package</th>
                            <th>Bay</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $row): ?>
                            <tr>
                                <td><small><?= htmlspecialchars($row['payment_reference']) ?></small></td>
                                <td><?= htmlspecialchars($row['vehicle_model']) ?><br><small><?= htmlspecialchars($row['plate_number']) ?></small></td>
                                <td><?= htmlspecialchars($row['package_name']) ?></td>
                                <td><?= htmlspecialchars($row['bay_name']) ?></td>
                                <td><?= htmlspecialchars($row['payment_method']) ?></td>
                                <td><?= PAYSTACK_CURRENCY ?> <?= number_format($row['price'], 2) ?></td>
                                <td><span class="badge <?= $row['payment_status'] === 'Paid' ? 'completed' : 'in-queue' ?>"><?= htmlspecialchars($row['payment_status']) ?></span></td>
                                <td><span class="badge <?= strtolower(str_replace(' ', '-', $row['status'])) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                                <td>
                                    <?php if ($row['payment_method'] === 'MoMo' && $row['payment_status'] !== 'Paid'): ?>
                                        <a href="pay.php?booking_id=<?= (int)$row['id'] ?>" class="btn-approve">Pay MoMo</a>
                                    <?php else: ?>
                                        <a href="receipt.php?ref=<?= urlencode($row['payment_reference']) ?>" class="btn-outline small">Receipt</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="9" style="text-align:center;">No bookings yet. <a href="index.php" style="color:#e11d48;">Book your first wash!</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
