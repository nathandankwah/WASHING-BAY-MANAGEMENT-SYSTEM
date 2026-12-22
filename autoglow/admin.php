<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Approve Cash Payment
    if (isset($_POST['approve_cash_id'])) {
        $id = (int)$_POST['approve_cash_id'];
        $stmt = $pdo->prepare("UPDATE bookings SET payment_status = 'Paid', cash_approved_by = ?, cash_approved_at = NOW() WHERE id = ? AND payment_method = 'Cash' AND payment_status = 'Pending'");
        $stmt->execute([$_SESSION['user_id'], $id]);
        if ($stmt->rowCount() > 0) {
            $message = "Cash payment for Booking #$id approved and added to revenue.";
        }
    }

    // 2. Approve / Complete Service in Queue
    if (isset($_POST['complete_id'])) {
        $id = (int)$_POST['complete_id'];
        $stmt = $pdo->prepare("SELECT bay_id, status FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        $booking = $stmt->fetch();

        if ($booking && $booking['status'] === 'In Queue') {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE bookings SET status = 'Completed', completed_at = NOW() WHERE id = ?")->execute([$id]);
            $pdo->prepare("UPDATE bays SET in_queue = GREATEST(0, in_queue - 1) WHERE id = ?")->execute([$booking['bay_id']]);
            $pdo->commit();
            $message = "Booking #$id marked as Completed.";
        }
    }

    // 3. Cancel Booking
    if (isset($_POST['cancel_id'])) {
        $id = (int)$_POST['cancel_id'];
        $stmt = $pdo->prepare("SELECT bay_id, status FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        $booking = $stmt->fetch();

        if ($booking && $booking['status'] === 'In Queue') {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ?")->execute([$id]);
            $pdo->prepare("UPDATE bays SET in_queue = GREATEST(0, in_queue - 1) WHERE id = ?")->execute([$booking['bay_id']]);
            $pdo->commit();
            $message = "Booking #$id cancelled.";
        }
    }

    // 4. Toggle Bay Status
    if (isset($_POST['toggle_bay_id'])) {
        $bay_id = (int)$_POST['toggle_bay_id'];
        $pdo->prepare("UPDATE bays SET status = IF(status='Operational', 'Maintenance', 'Operational') WHERE id = ?")->execute([$bay_id]);
        $message = "Bay status updated.";
    }
}

// Comprehensive Dashboard Tracking Metrics
$inQueueCount      = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'In Queue'")->fetchColumn();
$completedCount    = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Completed'")->fetchColumn();
$pendingCashCount  = $pdo->query("SELECT COUNT(*) FROM bookings WHERE payment_method = 'Cash' AND payment_status = 'Pending' AND status != 'Cancelled'")->fetchColumn();
$totalPaidRevenue  = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM bookings WHERE payment_status = 'Paid'")->fetchColumn();
$momoRevenue       = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM bookings WHERE payment_method = 'MoMo' AND payment_status = 'Paid'")->fetchColumn();
$cashRevenue       = $pdo->query("SELECT COALESCE(SUM(price), 0) FROM bookings WHERE payment_method = 'Cash' AND payment_status = 'Paid'")->fetchColumn();

$bays = $pdo->query("SELECT * FROM bays ORDER BY id ASC")->fetchAll();
$bookings = $pdo->query("
    SELECT bk.*, b.bay_name, u.full_name AS approver_name
    FROM bookings bk 
    JOIN bays b ON bk.bay_id = b.id 
    LEFT JOIN users u ON bk.cash_approved_by = u.id
    ORDER BY FIELD(bk.status, 'In Queue', 'Completed', 'Cancelled'), bk.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Nathan AutoGlow Prime</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-body">

    <header class="navbar">
        <div class="brand">
            <span class="brand-icon"><i class="fa-solid fa-car-side"></i></span>
            <div>
                <strong>AutoGlow</strong>
                <small>ADMIN DASHBOARD</small>
            </div>
        </div>
        <nav class="nav-links">
            <a href="index.php"><i class="fa-solid fa-globe"></i> View Site</a>
            <span class="admin-user"><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['username'] ?? 'admin') ?></span>
            <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </nav>
    </header>

    <main class="admin-container">
        <?php if ($message): ?>
            <div class="alert success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fa-solid fa-wallet"></i>
                <div>
                    <span>Total Paid Revenue</span>
                    <strong><?= PAYSTACK_CURRENCY ?> <?= number_format($totalPaidRevenue, 2) ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-mobile-screen-button"></i>
                <div>
                    <span>MoMo Revenue (Paystack)</span>
                    <strong><?= PAYSTACK_CURRENCY ?> <?= number_format($momoRevenue, 2) ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-money-bill-wave"></i>
                <div>
                    <span>Approved Cash Revenue</span>
                    <strong><?= PAYSTACK_CURRENCY ?> <?= number_format($cashRevenue, 2) ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-clock"></i>
                <div>
                    <span>Pending Cash Approvals</span>
                    <strong><?= (int)$pendingCashCount ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-hourglass-half"></i>
                <div>
                    <span>In Queue</span>
                    <strong><?= (int)$inQueueCount ?></strong>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-circle-check"></i>
                <div>
                    <span>Completed Services</span>
                    <strong><?= (int)$completedCount ?></strong>
                </div>
            </div>
        </div>

        <section class="panel">
            <h2>Service Queue, Payments & Approvals</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Vehicle / Plate</th>
                            <th>Package</th>
                            <th>Bay</th>
                            <th>Method</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $row): ?>
                            <tr>
                                <td><?= (int)$row['id'] ?></td>
                                <td><?= htmlspecialchars($row['customer_name']) ?><br><small><?= htmlspecialchars($row['customer_email']) ?></small></td>
                                <td><?= htmlspecialchars($row['vehicle_model']) ?><br><small><?= htmlspecialchars($row['plate_number']) ?></small></td>
                                <td><?= htmlspecialchars($row['package_name']) ?><br><small><?= PAYSTACK_CURRENCY ?> <?= number_format($row['price'], 2) ?></small></td>
                                <td><?= htmlspecialchars($row['bay_name']) ?></td>
                                <td>
                                    <span class="badge <?= $row['payment_method'] === 'MoMo' ? 'completed' : 'in-queue' ?>">
                                        <?= htmlspecialchars($row['payment_method']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= $row['payment_status'] === 'Paid' ? 'completed' : 'in-queue' ?>">
                                        <?= htmlspecialchars($row['payment_status']) ?>
                                    </span>
                                    <?php if ($row['payment_method'] === 'Cash' && $row['payment_status'] === 'Paid' && $row['approver_name']): ?>
                                        <br><small>By <?= htmlspecialchars($row['approver_name']) ?></small>
                                    <?php endif; ?>
                                    <br><a href="receipt.php?ref=<?= urlencode($row['payment_reference']) ?>" style="font-size:11px;color:#38bdf8;">Receipt</a>
                                </td>
                                <td>
                                    <span class="badge <?= strtolower(str_replace(' ', '-', $row['status'])) ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['payment_method'] === 'Cash' && $row['payment_status'] === 'Pending' && $row['status'] !== 'Cancelled'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="approve_cash_id" value="<?= (int)$row['id'] ?>">
                                            <button type="submit" class="btn-cash" title="Approve Cash Payment Received">
                                                <i class="fa-solid fa-money-bill-wave"></i> Approve Cash
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($row['status'] === 'In Queue'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="complete_id" value="<?= (int)$row['id'] ?>">
                                            <button type="submit" class="btn-approve" title="Mark Service Done">
                                                <i class="fa-solid fa-check"></i> Done
                                            </button>
                                        </form>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="cancel_id" value="<?= (int)$row['id'] ?>">
                                            <button type="submit" class="btn-cancel" title="Cancel Booking">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="9" style="text-align:center;">No bookings yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <h2>Manage Wash Bays</h2>
            <div class="bay-preview-grid">
                <?php foreach ($bays as $bay): ?>
                    <div class="bay-preview-card">
                        <div class="bay-header">
                            <strong><?= htmlspecialchars($bay['bay_name']) ?></strong>
                            <span class="status-dot <?= $bay['status'] === 'Operational' ? 'green' : 'red' ?>"></span>
                        </div>
                        <p class="bay-car"><?= htmlspecialchars($bay['status']) ?> — <?= (int)$bay['in_queue'] ?> in queue</p>
                        <form method="POST" style="margin-top:10px;">
                            <input type="hidden" name="toggle_bay_id" value="<?= (int)$bay['id'] ?>">
                            <button type="submit" class="btn-outline small">Toggle Status</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</body>
</html>
