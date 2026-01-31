<?php
session_start();
?>

<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOCUMENT</title>
    <link rel="stylesheet" href="public/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="public/css/header.css">
    <link rel="stylesheet" href="public/css/topbar.css">
    <link rel="stylesheet" href="public/css/posts.css">
</head>
<body>
    <!-- Üst Çubuk (Topbar) -->
    <div class="topbar">
        <div class="topbar target">
            <div class="wrapper">
                <div class="left">
                    <img src="./public/img/yeni_logo.png" alt="Health Voyage">
                    <div class="social-icons">
                        <i class="fab fa-facebook-f"></i>
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-twitter"></i>
                        <i class="fab fa-pinterest-p"></i>
                    </div>
                </div>
                <div class="center">
                    <a href="/">HOME</a>
                    <a href="pages/about.php">ABOUT</a>
                    <a href="pages/services.html">SERVICES</a>
                    <a href="pages/contact_us.html">CONTACT US</a>
                </div>
                <div class="right">
                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <a href="pages/logout.php"><button class="sign-in">Logout</button></a>
                    <?php else: ?>
                        <button class="sign-in" onclick="openLoginModal()">Sign In</button>
                    <?php endif; ?>
                    <a href="pages/register.php"><button class="sign-up">Sign Up</button></a>
                    <button class="book-appointment">Book Appointment</button>
                    <span>
                        <img src="./public/img/logo1.png" alt="Profile">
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
            <form action="pages/login.php" method="POST">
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

    <header class="header target">
        <img src="./public/img/header_foto.png" alt="background">
        <h1>Sağlıkta Yeni Bir Deneyim</h1>
        <h3>A New Experience In Health</h3>
    </header>

    <div class="home">
        <div class="wrapper">
            <div class="posts">
                <div class="post target">
                    <img src="./public/img/general_dentistry.webp" alt="first">
                    <h3>General & Family Dentistry</h3>
                    <p>Our experienced dentists provide high-quality care in a friendly environment.</p>
                </div>
                <div class="post target">
                    <img src="./public/img/cosmetic_dentistry.webp" alt="second">
                    <h3>Cosmetic Dentistry</h3>
                    <p>Whether it's procedures like veneers, contouring, or dental bonding, our cosmetic experts have you covered.</p>
                </div>
                <div class="post target">
                    <img src="./public/img/dental_emergencies.webp" alt="third">
                    <h3>Dental Emergencies</h3>
                    <p>Even the best-cared-for teeth occasionally need a little help. No matter the need or emergency.</p>
                </div>
                <div class="post target">
                    <img src="./public/img/teeth.webp" alt="forth">
                    <h3>Teeth Whitening</h3>
                    <p>Our whitenings are both easy and non-invasive, and we can remove years of stain.</p>
                </div>
                <div class="post target">
                    <img src="./public/img/invisalign.webp" alt="fifth">
                    <h3>Orthodontic Treatment</h3>
                    <p>Proven results at half the average cost of braces, schedule your appointment today!</p>
                </div>
                <div class="post target">
                    <img src="./public/img/specialty.webp" alt="sixth">
                    <h3>Specialty & Oral Surgery</h3>
                    <p>Complete Specialty Solutions provide the best care for all your oral surgery and specialty needs.</p>
                </div>
            </div>
            <!-- Doktorlar bölümü -->
            <div class="doctors">
                <h2>Öne Çıkan Doktorlarımız</h2>
                <p>Bir sayfanın düzenine bakarken, okuyucunun içeriğin okunabilirliği nedeniyle dikkatinin dağılacağı uzun süredir bilinen bir gerçektir.</p>
                <div class="doctor-list">
                    <div class="doctor-card">
                        <img src="./public/img/doktor1.jpeg" alt="Dr. Ali Vefa">
                        <div class="doctor-info">
                            <div class="contact-icons">
                                <span><i class="fas fa-phone"></i></span>
                                <span><i class="fas fa-envelope"></i></span>
                            </div>
                            <h3>Dr. Ali Vefa</h3>
                            <p class="specialty">Pediatrist</p>
                            <a href="#" class="view-profile">Profili Görüntüle <span>→</span></a>
                        </div>
                    </div>
                    <div class="doctor-card">
                        <img src="./public/img/doktor2.jpeg" alt="Dr. Murat Sancak">
                        <div class="doctor-info">
                            <div class="contact-icons">
                                <span><i class="fas fa-phone"></i></span>
                                <span><i class="fas fa-envelope"></i></span>
                            </div>
                            <h3>Dr. Murat Sancak</h3>
                            <p class="specialty">Radyolog</p>
                            <a href="#" class="view-profile">Profili Görüntüle <span>→</span></a>
                        </div>
                    </div>
                    <div class="doctor-card">
                        <img src="./public/img/doktor3.jpeg" alt="Dr. Jale Güneş">
                        <div class="doctor-info">
                            <div class="contact-icons">
                                <span><i class="fas fa-phone"></i></span>
                                <span><i class="fas fa-envelope"></i></span>
                            </div>
                            <h3>Dr. Jale Güneş</h3>
                            <p class="specialty">Nörolog</p>
                            <a href="#" class="view-profile">Profili Görüntüle <span>→</span></a>
                        </div>
                    </div>
                </div>
                <button class="load-more">Daha Fazla Yükle</button>
            </div>
            <!-- Hasta Hikayeleri Bölümü -->
            <div class="stories">
                <h2>Hastalarımızın Hikayeleri</h2>
                <p>Hastalarımızın deneyimlerini okuyarak hizmetlerimiz hakkında daha fazla bilgi edinin.</p>
                <div class="story-list">
                    <div class="story-card">
                        <img src="./public/img/patient1.jpg" alt="Ayşe Yılmaz">
                        <div class="story-info">
                            <div class="story-header">
                                <h3>Ayşe Yılmaz</h3>
                                <p class="story-date">15 Nisan 2024</p>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="story-text">Diş beyazlatma işleminden çok memnun kaldım. Doktorlar çok ilgiliydi ve işlem sırasında kendimi çok rahat hissettim. Kesinlikle tavsiye ederim!</p>
                        </div>
                    </div>
                    <div class="story-card">
                        <img src="./public/img/patient2.jpg" alt="Mehmet Kaya">
                        <div class="story-info">
                            <div class="story-header">
                                <h3>Mehmet Kaya</h3>
                                <p class="story-date">22 Mayıs 2024</p>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <p class="story-text">Acil diş problemim için geldim ve hemen yardımcı oldular. Personel çok nazik ve profesyonel. Teşekkür ederim!</p>
                        </div>
                    </div>
                    <div class="story-card">
                        <img src="./public/img/patient3.jpg" alt="Elif Demir">
                        <div class="story-info">
                            <div class="story-header">
                                <div>
                                    <h3>Elif Demir</h3>
                                    <p class="story-date">10 Haziran 2024</p>
                                </div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="story-text">Ortodontik tedavi sürecim harika geçti. Dişlerim şimdi çok daha düzgün ve gülüşümden çok memnunum.</p>
                        </div>
                    </div>
                </div>
                <button class="see-all">Tüm Hikayeleri Gör</button>
            </div>
            <!-- Why Choose Our Dentist Bölümü -->
            <div class="why-choose-dentist">
                <div class="wrapper">
                    <div class="doctor-image">
                        <img src="./public/img/doktor1.jpeg" alt="Dentist Photo">
                    </div>
                    <div class="dentist-info">
                        <h2>Why Choose Our Dentist</h2>
                        <p>Dentistry is both an art and a science. We employ the latest technologies in dentistry and continually train our staff on the latest methodologies and best practices.</p>
                        <ul>
                            <li><i class="fas fa-check"></i> Comprehensive Services</li>
                            <li><i class="fas fa-check"></i> Personalized Treatment Plans</li>
                            <li><i class="fas fa-check"></i> Advanced Technology</li>
                        </ul>
                    </div>
                </div>
                <div class="stats-section">
                    <div class="stat-card">
                        <span class="stat-number">560</span>
                        <span class="stat-text">Happy Patients</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">342</span>
                        <span class="stat-text">Online Booking</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">15</span>
                        <span class="stat-text">Years of Experience</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">100%</span>
                        <span class="stat-text">Clean & Comfortable</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Bölümü -->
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
                    <li><a href="pages/about.php">About</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="pages/contact_us.html">Contact Us</a></li>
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
    <script src="public/js/login.js"></script>
    <script src="public/js/search.js"></script>
    <script src="public/js/scroll.js"></script>
</body>
</html>