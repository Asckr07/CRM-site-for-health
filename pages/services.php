<?php
session_start();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Dental Clinic</title>
    <link rel="stylesheet" href="../public/css/topbar.css">
    <link rel="stylesheet" href="../public/css/services.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
</head>
<body>
    <!-- Üst Çubuk (Topbar) -->
    <div class="topbar">
        <div class="topbar target">
            <div class="wrapper">
                <div class="left">
                    <img src="../public/img/yeni_logo.png" alt="Health Voyage">
                    <div class="social-icons">
                        <i class="fab fa-facebook-f"></i>
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-twitter"></i>
                        <i class="fab fa-pinterest-p"></i>
                    </div>
                </div>
                <div class="center">
                    <a href="../index.php">HOME</a>
                    <a href="about.php">ABOUT</a>
                    <a href="services.php">SERVICES</a>
                    <a href="contact_us.html">CONTACT US</a>
                </div>
                <div class="right">
                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <a href="logout.php"><button class="sign-in">Logout</button></a>
                    <?php else: ?>
                        <button class="sign-in" onclick="openLoginModal()">Sign In</button>
                    <?php endif; ?>
                    <a href="register.php"><button class="sign-up">Sign Up</button></a>
                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <a href="dashboard.php"><button class="book-appointment">Book Appointment</button></a>
                    <?php endif; ?>
                    <span>
                        <img src="../public/img/logo1.png" alt="Profile">
                    </span>
                    <div class="searchEngine" id="searchEngine">
                        <input type="text" placeholder="...">
                        <i class="fas fa-search" id="searchIcon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeLoginModal()">×</span>
            <h2>Giriş Yap</h2>
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="identity_number">Kimlik Numarası</label>
                    <input type="text" id="identity_number" name="identity_number" required>
                </div>
                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" name="login">Giriş Yap</button>
            </form>
        </div>
    </div>

    <!-- Services Section -->
    <section class="services-section">
        <div class="services-header">
            <h1>Our Services</h1>
            <p>Explore our comprehensive services, from general dentistry to cosmetic procedures, with compassionate care at transparent pricing.</p>
        </div>
        <div class="services-container">
            <div class="service-card">
                <i class="fas fa-tooth"></i>
                <h3>General & Family Dentistry</h3>
                <p>Our experienced dentists provide high-quality care in a friendly environment.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-paint-brush"></i>
                <h3>Cosmetic Dentistry</h3>
                <p>Whether it's procedures like veneers, contouring, or dental bonding, our cosmetic experts have you covered.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-ambulance"></i>
                <h3>Dental Emergencies</h3>
                <p>Even the best-cared-for teeth occasionally need a little help. No matter the need or emergency.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-smile-beam"></i>
                <h3>Teeth Whitening</h3>
                <p>Our whitenings are both easy and non-invasive, and we can remove years of stain.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-braces"></i>
                <h3>Orthodontic Treatment</h3>
                <p>Proven results at half the average cost of braces, schedule your appointment today!</p>
            </div>
            <div class="service-card">
                <i class="fas fa-user-md"></i>
                <h3>Specialty & Oral Surgery</h3>
                <p>Complete specialty solutions provide the best care for all your oral surgery and specialty needs.</p>
            </div>
        </div>
        <a href="#" class="see-all">See All Services <span>→</span></a>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="wrapper">
            <div class="footer-section newsletter">
                <h3>Stay Tuned With Our Newsletter</h3>
                <div class="newsletter-input">
                    <input type="email" placeholder="Enter your email">
                    <button type="submit">Submit</button>
                </div>
            </div>
            <div class="footer-section about">
                <h3>About Us</h3>
                <ul>
                    <li><a href="about.php">About</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact_us.html">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-section services">
                <h3>Services</h3>
                <ul>
                    <li><a href="#">Terms</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3>Talk To Us</h3>
                <ul>
                    <li><a href="tel:+971123456789">+971 123 456 789</a></li>
                    <li><a href="mailto:yourdentist@gmail.com">yourdentist@gmail.com</a></li>
                    <li>Dubai, Sheikh Zayed Road</li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="../public/js/login.js"></script>
    <script src="../public/js/search.js"></script>
    <script src="../public/js/scroll.js"></script>
</body>
</html>