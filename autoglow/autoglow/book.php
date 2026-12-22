<?php
session_start();
header('Content-Type: application/json');
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$customer_name  = trim($_POST['customer_name'] ?? '');
$customer_email = trim($_POST['customer_email'] ?? '');
$vehicle_model  = trim($_POST['vehicle_model'] ?? '');
$plate_number   = trim($_POST['plate_number'] ?? '');
$package_name   = trim($_POST['package_name'] ?? '');
$bay_id         = (int)($_POST['bay_id'] ?? 0);
$payment_method = trim($_POST['payment_method'] ?? 'MoMo');
$user_id        = $_SESSION['user_id'] ?? null;

if (!in_array($payment_method, ['Cash', 'MoMo'], true)) {
    $payment_method = 'MoMo';
}

$prices = [
    'Glint'       => 45.00,
    'Shine'       => 60.00,
    'Gloss'       => 75.00,
    'Ceramic Pro' => 150.00,
];

if (!$customer_name || !$customer_email || !$vehicle_model || !$plate_number || !isset($prices[$package_name]) || !$bay_id) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all fields correctly.']);
    exit;
}

try {
    $reference = 'AGP-' . strtoupper(uniqid());
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO bookings (user_id, customer_name, customer_email, vehicle_model, plate_number, package_name, price, bay_id, payment_method, payment_reference, payment_status, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'In Queue')
    ");
    $stmt->execute([$user_id, $customer_name, $customer_email, $vehicle_model, $plate_number, $package_name, $prices[$package_name], $bay_id, $payment_method, $reference]);
    $booking_id = $pdo->lastInsertId();

    if ($payment_method === 'Cash') {
        $pdo->prepare("UPDATE bays SET in_queue = in_queue + 1, current_vehicle = ? WHERE id = ?")
            ->execute([$vehicle_model, $bay_id]);
        $pdo->commit();

        echo json_encode([
            'success' => true,
            'redirect' => "receipt.php?ref=" . urlencode($reference),
            'message' => 'Cash booking created! Awaiting admin payment approval.'
        ]);
    } else {
        $pdo->commit();
        echo json_encode([
            'success' => true,
            'redirect' => "pay.php?booking_id={$booking_id}",
            'message' => 'Redirecting to Paystack MoMo payment...'
        ]);
    }
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'Error creating booking. Please try again.']);
}
?>
