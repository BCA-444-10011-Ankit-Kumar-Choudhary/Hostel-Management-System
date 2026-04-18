<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Details | <?php echo $SITE_NAME; ?></title>

    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">

    <!-- Dynamic Theme Colors -->
    <style>
        :root {
            --primary-color:
                <?php echo $PRIMARY_COLOR; ?>
            ;
            --secondary-color:
                <?php echo $SECONDARY_COLOR; ?>
            ;
            --accent-color:
                <?php echo $ACCENT_COLOR; ?>
            ;
        }
    </style>
</head>

<body style="background-color: var(--bg-light);">

    <!-- Navigation -->
    <nav id="navbar">
        <a href="index.php" class="logo"><?php echo $SITE_NAME; ?></a>
        <ul class="nav-links">
            <li><a href="index.php#home">Home</a></li>
            <li><a href="#single">Single</a></li>
            <li><a href="#double">Double</a></li>
            <li><a href="#triple">Triple</a></li>
            <li><a href="index.php#facilities">Amenities</a></li>
            <li><a href="index.php#contact" class="btn-primary-nav">Book Now</a></li>
        </ul>
    </nav>

    <!-- Header Spacer -->
    <div style="height: 100px;"></div>

    <!-- Page Header -->
    <section
        style="background: linear-gradient(to right, var(--primary-color), var(--secondary-color)); color: white; text-align: center; padding: 100px 10%; border-radius: 0 0 60px 60px;">
        <h4
            style="font-weight: 700; opacity: 0.8; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 2px;">
            DISCOVER YOUR SPACE</h4>
        <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 20px; letter-spacing: -1px;">Premium
            Accommodations</h1>
        <p style="font-size: 1.25rem; opacity: 0.9; max-width: 700px; margin: 0 auto;"><?php echo $SITE_TAGLINE; ?></p>
    </section>

    <!-- Room Details Section -->
    <section class="room-details-section">

        <!-- Single Bed Room -->
        <div class="room-card reveal" id="single">
            <div class="room-image">
                <img src="assets/images/single_bed.png" alt="Single Bed Luxury Room">
            </div>
            <div class="room-info">
                <div class="room-badge">Privacy First</div>
                <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 15px; letter-spacing: -1px;">Single
                    Executive Suite</h2>
                <div class="price-tag" style="position: static; margin-bottom: 25px; display: inline-block;"><?php echo $CURRENCY . $PRICE_SINGLE; ?>
                    <span style="font-size: 14px; font-weight: 400; color: var(--text-muted);">/ month</span>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 30px;">Designed for the high-achiever who values
                    absolute silence and personal space. Each suite features premium furniture and plenty of natural
                    light.</p>
                <ul class="amenity-list" style="margin-bottom: 40px;">
                    <li><i class="fas fa-check-circle"></i> Ergonomic Desk Set</li>
                    <li><i class="fas fa-check-circle"></i> Premium Queen Bed</li>
                    <li><i class="fas fa-check-circle"></i> Private SMART AC</li>
                    <li><i class="fas fa-check-circle"></i> Personal Wardrobe</li>
                    <li><i class="fas fa-check-circle"></i> Attached Balcony</li>
                    <li><i class="fas fa-check-circle"></i> High-Speed LAN</li>
                </ul>
                <a href="index.php#contact" class="btn-primary">Reserve Suite</a>
            </div>
        </div>

        <!-- Double Bed Room -->
        <div class="room-card alt reveal" id="double">
            <div class="room-image">
                <img src="assets/images/double_bed.png" alt="Double Bed Luxury Room">
            </div>
            <div class="room-info">
                <div class="room-badge" style="background: rgba(6, 182, 212, 0.1); color: var(--secondary-color);">
                    Collaborative Living</div>
                <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 15px; letter-spacing: -1px;">Twin Shared
                    Studio</h2>
                <div class="price-tag" style="position: static; margin-bottom: 25px; display: inline-block;"><?php echo $CURRENCY . $PRICE_DOUBLE; ?>
                    <span style="font-size: 14px; font-weight: 400; color: var(--text-muted);">/ month</span>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 30px;">The perfect balance of social interaction and
                    comfort. Ideal for friends or classmates who want a shared yet high-end living experience.</p>
                <ul class="amenity-list" style="margin-bottom: 40px;">
                    <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Dual Study Stations
                    </li>
                    <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Spacious Layout</li>
                    <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Dedicated Storage
                    </li>
                    <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Weekly Deep Clean
                    </li>
                    <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Smart Lightning</li>
                    <li><i class="fas fa-check-circle" style="color: var(--secondary-color);"></i> Fiber WiFi</li>
                </ul>
                <a href="index.php#contact" class="btn-primary"
                    style="background: var(--secondary-color); box-shadow: 0 10px 20px rgba(6, 182, 212, 0.2);">Secure
                    Spot</a>
            </div>
        </div>

        <!-- Triple Bed Room -->
        <div class="room-card reveal" id="triple">
            <div class="room-image">
                <img src="assets/images/triple_bed.png" alt="Triple Bed Luxury Room">
            </div>
            <div class="room-info">
                <div class="room-badge" style="background: rgba(244, 63, 94, 0.1); color: var(--accent-color);">Budget
                    Centric</div>
                <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 15px; letter-spacing: -1px;">Community
                    Pod</h2>
                <div class="price-tag" style="position: static; margin-bottom: 25px; display: inline-block;"><?php echo $CURRENCY . $PRICE_TRIPLE; ?>
                    <span style="font-size: 14px; font-weight: 400; color: var(--text-muted);">/ month</span>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 30px;">Maximum value meets premium quality. Perfect
                    for the extroverted student who loves being surrounded by their crew and making new connections.</p>
                <ul class="amenity-list" style="margin-bottom: 40px;">
                    <li><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Social Atmosphere</li>
                    <li><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Optimized Storage</li>
                    <li><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Balcony Access</li>
                    <li><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Daily Housekeeping</li>
                    <li><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Best Price Point</li>
                    <li><i class="fas fa-check-circle" style="color: var(--accent-color);"></i> Secure Entry</li>
                </ul>
                <a href="index.php#contact" class="btn-primary"
                    style="background: var(--accent-color); box-shadow: 0 10px 20px rgba(244, 63, 94, 0.2);">Apply
                    Now</a>
            </div>
        </div>

    </section>

    <!-- Comprehensive Facilities -->
    <section class="reveal" id="all-facilities" style="background: white; border-radius: 60px 60px 0 0;">
        <h2 class="section-title">Beyond the Bed</h2>
        <div class="facilities-detail-grid">
            <div class="facility-detail-card" style="border: 1px solid rgba(0,0,0,0.05);">
                <i class="fas fa-utensils" style="font-size: 2rem; color: var(--primary-color);"></i>
                <h3 style="font-weight: 700;">Zero-Mile Dining</h3>
                <p>Enjoy fresh, chef-prepared meals using locally sourced ingredients. Our rotating menu ensures you
                    never get bored of healthy eating.</p>
            </div>
            <div class="facility-detail-card" style="border: 1px solid rgba(0,0,0,0.05);">
                <i class="fas fa-brain" style="font-size: 2rem; color: var(--secondary-color);"></i>
                <h3 style="font-weight: 700;">Deep Focus Library</h3>
                <p>Designed for zero distractions. Ergonomic seating, noise-canceling environment, and 24/7 access for
                    those final exam weeks.</p>
            </div>
            <div class="facility-detail-card" style="border: 1px solid rgba(0,0,0,0.05);">
                <i class="fas fa-shield-alt" style="font-size: 2rem; color: #4f46e5;"></i>
                <h3 style="font-weight: 700;">Advanced Security</h3>
                <p>Multi-factor biometric entry, AI-powered surveillance, and an on-call security team available 24
                    hours a day.</p>
            </div>
            <div class="facility-detail-card" style="border: 1px solid rgba(0,0,0,0.05);">
                <i class="fas fa-dumbbell" style="font-size: 2rem; color: var(--accent-color);"></i>
                <h3 style="font-weight: 700;">Fitness Center</h3>
                <p>Maintain your health with a modern gym featuring cardio machines, free weights, and dedicated yoga
                    space.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <h3 style="margin-bottom: 20px; color: white; font-weight: 800;"><?php echo $SITE_NAME; ?></h3>
                <p style="color: #94a3b8; max-width: 400px;">Redefining student lifestyle through premium design and
                    smart community living. Your success begins with where you live.</p>
            </div>
            <div class="footer-right">
                <div class="footer-links">
                    <h4>Navigate</h4>
                    <ul>
                        <li><a href="index.php#home">Primary</a></li>
                        <li><a href="index.php#gallery">Spaces</a></li>
                        <li><a href="index.php#facilities">Amenities</a></li>
                        <li><a href="admin/login.php">Portal</a></li>
                    </ul>
                </div>
                <div class="footer-socials">
                    <h4>Connect</h4>
                    <div class="social-icons">
                        <a href="<?php echo $SOCIAL_FACEBOOK; ?>"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo $SOCIAL_INSTAGRAM; ?>"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo $SOCIAL_TWITTER; ?>"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo $SOCIAL_LINKEDIN; ?>"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; <?php echo date('Y') . " " . $SITE_NAME; ?>. All Rights Reserved. | Built by
                <b><?php echo $DEVELOPER_NAME; ?></b> | ID: <?php echo $STUDENT_ID; ?>
            </p>
        </div>
    </footer>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>

</html>