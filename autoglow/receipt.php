<?php
session_start();
require_once 'config/db.php';

$ref = trim($_GET['ref'] ?? '');
$stmt = $pdo->prepare("
    SELECT bk.*, b.bay_name, u.full_name AS approver_name
    FROM bookings bk 
    JOIN bays b ON bk.bay_id = b.id 
    LEFT JOIN users u ON bk.cash_approved_by = u.id
    WHERE bk.payment_reference = ?
");
$stmt->execute([$ref]);
$receipt = $stmt->fetch();

if (!$receipt) {
    die("Receipt not found. <a href='index.php'>Return Home</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt — <?= htmlspecialchars($receipt['payment_reference']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff; color: #000; } .auth-card { border: 1px solid #ccc; background: #fff; color: #000; } }
    </style>
</head>
<body class="auth-body">
    <div class="auth-card" style="max-width:520px;">
        <div style="text-align:center; margin-bottom:18px;">
            <h2 style="margin-bottom:4px;">Nathan AutoGlow Prime</h2>
            <small style="color:#94a3b8;">Official Booking & Payment Receipt</small>
        </div>

        <div style="border-top:1px dashed #334155; border-bottom:1px dashed #334155; padding:16px 0; font-size:14px; line-height:1.9;">
            <div><strong>Reference:</strong> <?= htmlspecialchars($receipt['payment_reference']) ?></div>
            <div><strong>Date:</strong> <?= htmlspecialchars($receipt['created_at']) ?></div>
            <div><strong>Customer:</strong> <?= htmlspecialchars($receipt['customer_name']) ?></div>
            <div><strong>Email:</strong> <?= htmlspecialchars($receipt['customer_email']) ?></div>
            <div><strong>Vehicle:</strong> <?= htmlspecialchars($receipt['vehicle_model']) ?> (<?= htmlspecialchars($receipt['plate_number']) ?>)</div>
            <div><strong>Wash Package:</strong> <?= htmlspecialchars($receipt['package_name']) ?></div>
            <div><strong>Assigned Bay:</strong> <?= htmlspecialchars($receipt['bay_name']) ?></div>
            <div><strong>Payment Method:</strong> <?= htmlspecialchars($receipt['payment_method']) ?><?= $receipt['payment_method'] === 'MoMo' ? ' (Paystack)' : ' (At Bay)' ?></div>
            <div><strong>Payment Status:</strong> <span class="badge <?= strtolower($receipt['payment_status']) === 'paid' ? 'completed' : 'in-queue' ?>"><?= htmlspecialchars($receipt['payment_status']) ?></span></div>
            <?php if ($receipt['payment_method'] === 'Cash' && $receipt['payment_status'] === 'Paid' && $receipt['approver_name']): ?>
                <div><strong>Cash Approved By:</strong> <?= htmlspecialchars($receipt['approver_name']) ?> (<?= htmlspecialchars($receipt['cash_approved_at']) ?>)</div>
            <?php endif; ?>
            <div><strong>Service Status:</strong> <span class="badge <?= strtolower(str_replace(' ', '-', $receipt['status'])) ?>"><?= htmlspecialchars($receipt['status']) ?></span></div>
            <div style="margin-top:12px; font-size:20px;"><strong>Amount: <?= PAYSTACK_CURRENCY ?> <?= number_format($receipt['price'], 2) ?></strong></div>
        </div>

        <?php if ($receipt['payment_method'] === 'Cash' && $receipt['payment_status'] === 'Pending'): ?>
            <div class="alert error" style="margin-top:14px;">Please pay <strong><?= PAYSTACK_CURRENCY ?> <?= number_format($receipt['price'], 2) ?></strong> in cash at the wash bay. Admin will approve your payment on arrival.</div>
        <?php endif; ?>

        <div class="no-print" style="margin-top:18px; display:flex; gap:10px;">
            <button onclick="window.print()" class="btn-primary full-width">Print Receipt</button>
            <a href="index.php" class="btn-outline full-width" style="text-align:center;">Home</a>
        </div>
    </div>
</body>
</html>
