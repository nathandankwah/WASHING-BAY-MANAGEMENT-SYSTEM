<?php
session_start();
require_once 'config/db.php';

$booking_id = (int)($_GET['booking_id'] ?? 0);
$stmt = $pdo->prepare("SELECT bk.*, b.bay_name FROM bookings bk JOIN bays b ON bk.bay_id = b.id WHERE bk.id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking) {
    die("Booking not found. <a href='index.php'>Return Home</a>");
}

if ($booking['payment_method'] === 'Cash' || $booking['payment_status'] === 'Paid') {
    header("Location: receipt.php?ref=" . urlencode($booking['payment_reference']));
    exit;
}

$amountInPesewas = (int)round($booking['price'] * 100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoMo Payment — Nathan AutoGlow Prime</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://js.paystack.co/v1/inline.js"></script>
</head>
<body class="auth-body">
    <div class="auth-card">
        <h2>Pay with Mobile Money</h2>
        <p class="auth-sub">Order Ref: <strong><?= htmlspecialchars($booking['payment_reference']) ?></strong></p>

        <div style="margin:18px 0; font-size:14px; line-height:1.8; background:#0f1116; padding:14px; border-radius:8px;">
            <div><strong>Customer:</strong> <?= htmlspecialchars($booking['customer_name']) ?></div>
            <div><strong>Vehicle:</strong> <?= htmlspecialchars($booking['vehicle_model']) ?> (<?= htmlspecialchars($booking['plate_number']) ?>)</div>
            <div><strong>Package:</strong> <?= htmlspecialchars($booking['package_name']) ?></div>
            <div><strong>Bay:</strong> <?= htmlspecialchars($booking['bay_name']) ?></div>
            <div><strong>Method:</strong> Mobile Money (Paystack)</div>
            <div style="margin-top:8px; font-size:18px; color:#4ade80;"><strong>Total: <?= PAYSTACK_CURRENCY ?> <?= number_format($booking['price'], 2) ?></strong></div>
        </div>

        <button type="button" class="btn-primary full-width" onclick="payWithPaystack()">Pay Now with MoMo (Paystack)</button>
        <p class="auth-back"><a href="index.php">Cancel & Return Home</a></p>
    </div>

    <script>
    function payWithPaystack() {
        let handler = PaystackPop.setup({
            key: '<?= PAYSTACK_PUBLIC_KEY ?>',
            email: '<?= htmlspecialchars($booking['customer_email'], ENT_QUOTES) ?>',
            amount: <?= $amountInPesewas ?>,
            currency: '<?= PAYSTACK_CURRENCY ?>',
            channels: ['mobile_money'],
            ref: '<?= htmlspecialchars($booking['payment_reference'], ENT_QUOTES) ?>',
            callback: function(response) {
                window.location.href = 'verify_payment.php?reference=' + encodeURIComponent(response.reference);
            },
            onClose: function() {
                alert('MoMo payment window closed. You can complete payment anytime.');
            }
        });
        handler.openIframe();
    }
    </script>
</body>
</html>
