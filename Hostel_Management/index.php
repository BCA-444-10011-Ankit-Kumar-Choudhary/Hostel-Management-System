<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $SITE_NAME; ?> | Smart Student Living
    </title>
    <meta name="description"
        content="Experience modern student living at <?php echo $SITE_NAME; ?>. Premium amenities, safe environment, and community focused.">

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

<body>

    <!-- Navigation -->
    <nav id="navbar">
        <a href="#" class="logo">
            <?php echo $SITE_NAME; ?>
        </a>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#gallery">Spaces</a></li>
            <li><a href="#facilities">Amenities</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact" class="btn-primary-nav">Book Now</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-badge-top">✨ New Standards of Living</div>
            <h1><span>Smart Living</span><br>For Modern Students</h1>
            <p><?php echo $SITE_TAGLINE; ?> Join the most vibrant community in the city at <?php echo $SITE_NAME; ?>.
            </p>
            <div class="hero-btns">
                <a href="#contact" class="btn-primary">Reserve Your Spot</a>
                <a href="#gallery" class="btn-secondary-hero">View Rooms <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="reveal" id="gallery">
        <h2 class="section-title">Designed for Comfort</h2>
        <div class="gallery-grid">
            <a href="room_details.php#single" class="gallery-item" style="text-decoration: none;">
                <img src="assets/images/single_bed.png" alt="Single Bed Luxury Room">
                <div class="gallery-overlay">
                    <h3>Private Suite</h3>
                    <p>Starting at <?php echo $CURRENCY . $PRICE_SINGLE; ?></p>
                </div>
            </a>
            <a href="room_details.php#double" class="gallery-item" style="text-decoration: none;">
                <img src="assets/images/double_bed.png" alt="Double Bed Luxury Room">
                <div class="gallery-overlay">
                    <h3>Shared Studio</h3>
                    <p>Starting at <?php echo $CURRENCY . $PRICE_DOUBLE; ?></p>
                </div>
            </a>
            <a href="room_details.php#triple" class="gallery-item" style="text-decoration: none;">
                <img src="assets/images/triple_bed.png" alt="Triple Bed Luxury Room">
                <div class="gallery-overlay">
                    <h3>Community Pod</h3>
                    <p>Starting at <?php echo $CURRENCY . $PRICE_TRIPLE; ?></p>
                </div>
            </a>
            <a href="room_details.php#all-facilities" class="gallery-item" style="text-decoration: none;">
                <img src="assets/images/mess.png" alt="Dining Facility">
                <div class="gallery-overlay">
                    <h3>Organic Dining</h3>
                    <p>Fresh meals daily</p>
                </div>
            </a>
            <a href="room_details.php#all-facilities" class="gallery-item" style="text-decoration: none;">
                <img src="assets/images/library.png" alt="Library Section">
                <div class="gallery-overlay">
                    <h3>Quiet Lab</h3>
                    <p>High-speed research</p>
                </div>
            </a>
            <a href="room_details.php#all-facilities" class="gallery-item" style="text-decoration: none;">
                <img src="assets/images/playground.png" alt="Playground Area">
                <div class="gallery-overlay">
                    <h3>Social Zone</h3>
                    <p>Relax & Connect</p>
                </div>
            </a>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="reveal" id="facilities">
        <h2 class="section-title">Why Students Love Us</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-fingerprint"></i>
                <h3>Biometric Access</h3>
                <p>Advanced security systems keeping our community safe and exclusive.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-wind"></i>
                <h3>Climate Control</h3>
                <p>Fully air-conditioned spaces across all rooms and study lounges.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-rocket"></i>
                <h3>Fiber Internet</h3>
                <p>Gigabit connection for uninterrupted online learning and entertainment.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-mug-hot"></i>
                <h3>Pantry Access</h3>
                <p>24/7 access to snacks and beverages for those late-night sessions.</p>
            </div>
        </div>
    </section>

    <!-- About & Tour Booking -->
    <section class="reveal" id="about" style="background: var(--bg-light);">
        <div class="about-tour">
            <div class="about-left">
                <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 10px;">EXPERIENCE THE
                    DIFFERENCE</h4>
                <h2>Join the <?php echo $SITE_NAME; ?> Lifestyle</h2>
                <p><?php echo $SITE_NAME; ?> represents the next generation of student accommodation. We don't just
                    provide a bed; we provide an ecosystem where you can thrive, study, and build lifelong friendships.
                </p>
                <p>Centrally located near top universities, our property offers the perfect balance of academic focus
                    and social vitality.</p>
                <div style="margin-top: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <h4 style="margin-bottom: 5px;">Call Us</h4>
                        <p style="color: var(--text-muted);"><?php echo $CONTACT_PHONE; ?></p>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Location</h4>
                        <p style="color: var(--text-muted);"><?php echo $CONTACT_ADDRESS; ?></p>
                    </div>
                </div>
            </div>
            <div class="appointment-right" id="contact">
                <h2>Schedule a Private Visit</h2>
                <form id="tourForm">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" placeholder="John Doe" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" placeholder="john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" placeholder="+91" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="date">Preferred Date</label>
                        <input type="date" id="date" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Anything Else?</label>
                        <textarea id="message" rows="3" placeholder="I'm interested in the Single Suite..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Request Appointment</button>
                    <p style="text-align: center; margin-top: 20px; font-size: 12px; color: var(--text-muted);">By
                        submitting, you agree to our privacy policy.</p>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <h3 style="margin-bottom: 20px; color: white; font-size: 24px; font-weight: 800;">
                    <?php echo $SITE_NAME; ?>
                </h3>
                <p style="color: #94a3b8; max-width: 400px; line-height: 1.8;">Setting the benchmark for premium student
                    accommodation. Safe, vibrant, and smart living spaces designed for growth.</p>
                <div style="margin-top: 30px;">
                    <a href="<?php echo $GOOGLE_MAPS_LINK; ?>" target="_blank" class="map-link">
                        <div
                            style="display: flex; align-items: center; gap: 15px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 16px;">
                            <i class="fas fa-location-arrow"
                                style="font-size: 1.5rem; color: var(--secondary-color);"></i>
                            <div>
                                <p style="font-weight: 700; color: #fff; margin:0;">Visit Campus</p>
                                <p style="color: #94a3b8; font-size: 0.85rem; margin:0;"><?php echo $CONTACT_ADDRESS; ?>
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="footer-right">
                <div class="footer-links">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#gallery">Spaces</a></li>
                        <li><a href="#facilities">Amenities</a></li>
                        <li><a href="admin/login.php">Management Portal</a></li>
                    </ul>
                </div>
                <div class="footer-socials">
                    <h4>Social</h4>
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

    <!-- Success Modal -->
    <div class="modal-overlay" id="successModal">
        <div class="modal-card">
            <div class="modal-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2>Request Received!</h2>
            <p id="modalMessage">Your tour request has been received. We will contact you soon!</p>
            <button class="btn-primary" onclick="closeModal()">Great, Thanks!</button>
        </div>
    </div>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>

</html>