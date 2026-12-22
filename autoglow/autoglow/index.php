<?php
session_start();
require_once 'config/db.php';
$bays = $pdo->query("SELECT * FROM bays ORDER BY id ASC")->fetchAll();
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = ($isLoggedIn && ($_SESSION['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nathan AutoGlow Prime — Premium Car Wash & Detailing</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="landing-body">

    <header class="navbar">
        <div class="brand">
            <span class="brand-icon"><i class="fa-solid fa-car-side"></i></span>
            <div>
                <strong>AutoGlow</strong>
                <small>PRIME DETAILING</small>
            </div>
        </div>
        <nav class="nav-links">
            <a href="#home">Home</a>
            <a href="#services">Services</a>
            <a href="#bays">Live Bays</a>
            <?php if ($isAdmin): ?>
                <a href="admin.php" class="nav-admin"><i class="fa-solid fa-gauge"></i> Admin Dashboard</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php elseif ($isLoggedIn): ?>
                <a href="customer_dashboard.php"><i class="fa-solid fa-receipt"></i> My Bookings</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                <a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </nav>
        <button class="btn-primary" onclick="openBookingModal()">Book Now &rarr;</button>
    </header>

    <section id="home" class="hero-slideshow">
        <div class="slide active" style="background-image: linear-gradient(90deg, rgba(10,10,12,0.92) 30%, rgba(10,10,12,0.35) 100%), url('https://images.unsplash.com/photo-1607860108855-64acf2078ed9?auto=format&fit=crop&w=1800&q=80');">
            <div class="hero-content">
                <span class="eyebrow">— WE WASH, YOU SHINE</span>
                <h1>Shining Cars,<br><span>Happy Drivers.</span></h1>
                <p>Clean, shine, and care — foam cannon washes, deep interior detailing, and ceramic protection built for your vehicle.</p>
                <div class="hero-actions">
                    <button class="btn-primary" onclick="openBookingModal()">Book a Wash</button>
                    <a href="#services" class="btn-outline">View Packages</a>
                </div>
            </div>
        </div>

        <div class="slide" style="background-image: linear-gradient(90deg, rgba(10,10,12,0.92) 30%, rgba(10,10,12,0.35) 100%), url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1800&q=80');">
            <div class="hero-content">
                <span class="eyebrow">— STUDIO PRECISION</span>
                <h1>Detailing<br><span class="gold">Done Right.</span></h1>
                <p>Paint correction, mirror-gloss polish, and hydrophobic ceramic coating inside our LED-lit detailing bays.</p>
                <div class="hero-actions">
                    <button class="btn-gold" onclick="openBookingModal('Ceramic Pro')">Book Ceramic Pro</button>
                    <a href="#bays" class="btn-outline">Check Live Queue</a>
                </div>
            </div>
        </div>

        <div class="slide" style="background-image: linear-gradient(90deg, rgba(10,10,12,0.92) 30%, rgba(10,10,12,0.35) 100%), url('https://images.unsplash.com/photo-1520340356584-f9917d1eea6f?auto=format&fit=crop&w=1800&q=80');">
            <div class="hero-content">
                <span class="eyebrow">— EXPRESS FOAM & WAX</span>
                <h1>Showroom Ready<br><span>In Minutes.</span></h1>
                <p>High-pressure undercarriage flush, spotless microfiber dry, and rich tire gloss for sedans, SUVs, and sports cars.</p>
                <div class="hero-actions">
                    <button class="btn-primary" onclick="openBookingModal('Gloss')">Book Gloss Wash</button>
                    <a href="dashboard.php" class="btn-outline">Open Bay Panel</a>
                </div>
            </div>
        </div>

        <div class="hero-stats">
            <div><i class="fa-solid fa-gem"></i><strong>5+</strong><span>Years Experience</span></div>
            <div><i class="fa-solid fa-shield-halved"></i><strong>1000+</strong><span>Vehicles Detailed</span></div>
            <div><i class="fa-solid fa-star"></i><strong>5.0</strong><span>Client Rating</span></div>
        </div>

        <div class="slider-controls">
            <button onclick="prevSlide()" aria-label="Previous Slide"><i class="fa-solid fa-chevron-left"></i></button>
            <div class="slider-dots">
                <span class="dot active" onclick="goToSlide(0)"></span>
                <span class="dot" onclick="goToSlide(1)"></span>
                <span class="dot" onclick="goToSlide(2)"></span>
            </div>
            <button onclick="nextSlide()" aria-label="Next Slide"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </section>

    <section id="services" class="services-strip">
        <div class="service-card" onclick="openBookingModal('Glint')">
            <i class="fa-solid fa-droplet"></i>
            <div>
                <h3>Glint Express</h3>
                <p>Exterior foam wash, rinse & dry — <strong>GHS 45</strong></p>
            </div>
        </div>
        <div class="service-card" onclick="openBookingModal('Shine')">
            <i class="fa-solid fa-couch"></i>
            <div>
                <h3>Shine Interior</h3>
                <p>Full vacuum, dash dress & glass — <strong>GHS 60</strong></p>
            </div>
        </div>
        <div class="service-card" onclick="openBookingModal('Gloss')">
            <i class="fa-solid fa-spray-can-sparkles"></i>
            <div>
                <h3>Gloss Wax</h3>
                <p>Deep wash + carnauba shine — <strong>GHS 75</strong></p>
            </div>
        </div>
        <div class="service-card" onclick="openBookingModal('Ceramic Pro')">
            <i class="fa-solid fa-shield-heart"></i>
            <div>
                <h3>Ceramic Pro</h3>
                <p>Long-term hydrophobic coat — <strong>GHS 150</strong></p>
            </div>
        </div>
    </section>

    <section id="bays" class="live-bays-section">
        <h2>Live Wash Bay Status</h2>
        <div class="bay-preview-grid">
            <?php foreach ($bays as $bay): ?>
                <div class="bay-preview-card">
                    <div class="bay-header">
                        <strong><?= htmlspecialchars($bay['bay_name']) ?></strong>
                        <span class="status-dot <?= $bay['status'] === 'Operational' ? 'green' : 'red' ?>"></span>
                    </div>
                    <p class="bay-car"><i class="fa-solid fa-car"></i> <?= htmlspecialchars($bay['current_vehicle']) ?></p>
                    <div class="bay-meta">
                        <span><i class="fa-solid fa-users"></i> <?= (int)$bay['in_queue'] ?> in queue</span>
                        <span><i class="fa-solid fa-clock"></i> ~<?= (int)$bay['avg_time'] ?> min</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <strong>Nathan AutoGlow Prime</strong>
                <p>Premium Car Wash &amp; Detailing Studio</p>
            </div>
            <div class="social-links">
                <a href="https://www.instagram.com/mrr.nate?dmpr=MW53Ync5YXNla2x3cQ%3D%3D&utm_source=qr" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.facebook.com/share/1F8DNBXr3D/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://www.linkedin.com/in/nathan-dankwah-404877367?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Nathan AutoGlow Prime. Made by <strong>Nathan</strong>.</p>
        </div>
    </footer>

    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeBookingModal()">&times;</span>
            <h2>Book a Wash Bay</h2>
            <p class="modal-sub">Pay instantly with Mobile Money (Paystack) or pay Cash at the bay.</p>
            <form id="bookingForm">
                <label>Full Name</label>
                <input type="text" name="customer_name" required value="<?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>" placeholder="e.g. Kwame Mensah">

                <label>Email Address (for Receipt)</label>
                <input type="email" name="customer_email" required value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" placeholder="e.g. kwame@example.com">

                <label>Vehicle Model</label>
                <input type="text" name="vehicle_model" required placeholder="e.g. Toyota Camry 2024">

                <label>Plate Number</label>
                <input type="text" name="plate_number" required placeholder="e.g. GR-2026-26">

                <div class="form-row">
                    <div>
                        <label>Wash Package</label>
                        <select name="package_name" id="packageSelect">
                            <option value="Glint">Glint (GHS 45)</option>
                            <option value="Shine">Shine (GHS 60)</option>
                            <option value="Gloss">Gloss (GHS 75)</option>
                            <option value="Ceramic Pro">Ceramic Pro (GHS 150)</option>
                        </select>
                    </div>
                    <div>
                        <label>Preferred Bay</label>
                        <select name="bay_id">
                            <?php foreach ($bays as $bay): ?>
                                <option value="<?= $bay['id'] ?>"><?= htmlspecialchars($bay['bay_name']) ?> (<?= $bay['in_queue'] ?> queued)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label>Payment Method</label>
                <select name="payment_method" id="paymentMethodSelect" required>
                    <option value="MoMo">Mobile Money (MoMo via Paystack)</option>
                    <option value="Cash">Cash (Requires Admin Approval)</option>
                </select>

                <button type="submit" id="bookingSubmitBtn" class="btn-primary full-width">Proceed to MoMo Payment</button>
                <p id="bookingMessage" class="form-msg"></p>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
