<?php
session_start();
require_once 'config/db.php';

$reference = trim($_GET['reference'] ?? '');
if (!$reference) {
    die("No payment reference provided.");
}

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
        "Cache-Control: no-cache",
    ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("Payment verification error: " . htmlspecialchars($err));
}

$result = json_decode($response, true);

if (isset($result['status']) && $result['status'] === true && ($result['data']['status'] ?? '') === 'success') {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE payment_reference = ?");
    $stmt->execute([$reference]);
    $booking = $stmt->fetch();

    if ($booking && $booking['payment_status'] !== 'Paid') {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE bookings SET payment_status = 'Paid' WHERE id = ?")->execute([$booking['id']]);
        $pdo->prepare("UPDATE bays SET in_queue = in_queue + 1, current_vehicle = ? WHERE id = ?")
            ->execute([$booking['vehicle_model'], $booking['bay_id']]);
        $pdo->commit();
    }

    header("Location: receipt.php?ref=" . urlencode($reference));
    exit;
} else {
    $pdo->prepare("UPDATE bookings SET payment_status = 'Failed' WHERE payment_reference = ?")->execute([$reference]);
    die("Payment verification failed. Please contact support with reference: " . htmlspecialchars($reference));
}
?>
