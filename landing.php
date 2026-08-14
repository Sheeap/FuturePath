<?php
/**
 * FuturePath - Landing Page
 * Bulacan Polytechnic College
 * AI-Powered Academic and Career Decision Support System
 */
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>FuturePath | AI-Powered Academic and Career Decision Support System</title>
    <meta name="description" content="FuturePath helps prospective students of Bulacan Polytechnic College discover the bachelor's degree program that best matches their profile, skills, interests, and career aspirations.">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/landing.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<!-- ===========================
     NAVBAR
=========================== -->
<header>
    <nav class="navbar">
        <div class="logo">
            <img src="assets/images/bpclogo.png" alt="BPC Logo">
            <h2>FuturePath</h2>
        </div>
        
        <ul class="nav-links">
            <li><a href="#home" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#degrees">Degree Programs</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        
        <a href="auth/login.php" class="login-btn">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </a>
    </nav>
</header>

<!-- ===========================
     HERO
=========================== -->
<section class="hero" id="home" style="background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('assets/images/landingimg.jpg'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="overlay"></div>
    <div class="hero-content">
        <h4>AI-Powered Academic and Career Decision Support System</h4>
        <h1>Plan Your College Journey with AI</h1>
        <p>
            FuturePath helps prospective students of Bulacan Polytechnic College 
            discover the bachelor's degree program that best matches their academic 
            profile, interests, skills, personality, learning preferences, and career aspirations.
        </p>
        
        <div class="hero-buttons">
            <a href="auth/login.php" class="btn-primary">
                <i class="fa-solid fa-rocket"></i> Get Started
            </a>
            <a href="#about" class="btn-secondary">
                <i class="fa-solid fa-circle-info"></i> Learn More
            </a>
        </div>
        
        <div class="hero-badges">
            <span><i class="fa-solid fa-brain"></i> AI Recommendation</span>
            <span><i class="fa-solid fa-graduation-cap"></i> BPC Degree Matching</span>
            <span><i class="fa-solid fa-book"></i> Curriculum-Aware Learning</span>
        </div>
    </div>
</section>


<!-- ===========================
     ABOUT
=========================== -->
<section class="about" id="about">
    <div class="container">
        <div class="about-image">
            <img src="assets/images/about.jpg" alt="About FuturePath">
        </div>
        <div class="about-text">
            <h2>About FuturePath</h2>
            <p>
                FuturePath is an AI-powered Academic and Career Decision Support 
                System developed to help prospective students of Bulacan Polytechnic 
                College choose the bachelor's degree program that best fits their 
                academic profile, interests, skills, and career aspirations.
            </p>
            <p>
                Once a student selects a degree program, FuturePath continues to 
                support their academic journey through a Curriculum-Aware AI 
                Academic Companion that provides personalized academic assistance 
                based on the official curriculum of their chosen program.
            </p>
            <a href="<?= BASE_URL ?>public/about.php" class="read-btn">
                Learn More <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===========================
     WHY CHOOSE FUTUREPATH
=========================== -->
<section class="features">
    <div class="section-title">
        <h2>Why Choose FuturePath?</h2>
        <p>Discover how FuturePath helps prospective students make informed decisions about their college journey.</p>
    </div>
    
    <div class="feature-grid">
        <div class="feature-card">
            <i class="fa-solid fa-brain"></i>
            <h3>AI Assessment</h3>
            <p>Complete an intelligent assessment that evaluates your academic profile, interests, skills, personality, and career aspirations.</p>
        </div>
        
        <div class="feature-card">
            <i class="fa-solid fa-bullseye"></i>
            <h3>Smart Degree Recommendation</h3>
            <p>Receive personalized bachelor's degree recommendations based on your compatibility score.</p>
        </div>
        
        <div class="feature-card">
            <i class="fa-solid fa-book-open"></i>
            <h3>Degree Comparison</h3>
            <p>Compare degree programs, curriculum, learning outcomes, and career opportunities before making your decision.</p>
        </div>
        
        <div class="feature-card">
            <i class="fa-solid fa-robot"></i>
            <h3>AI Academic Companion</h3>
            <p>Upload learning materials and receive AI-powered explanations, summaries, study guidance, and practice questions.</p>
        </div>
    </div>
</section>

<!-- ===========================
     HOW IT WORKS
=========================== -->
<section class="process">
    <div class="section-title">
        <h2>How FuturePath Works</h2>
        <p>Follow these simple steps to discover the right degree program.</p>
    </div>
    
    <div class="process-container">
        <div class="step">
            <div class="circle">1</div>
            <h3>Create Account</h3>
            <p>Create your FuturePath student account.</p>
        </div>
        <div class="arrow"><i class="fa-solid fa-arrow-right"></i></div>
        
        <div class="step">
            <div class="circle">2</div>
            <h3>Take AI Assessment</h3>
            <p>Answer assessment questions about yourself.</p>
        </div>
        <div class="arrow"><i class="fa-solid fa-arrow-right"></i></div>
        
        <div class="step">
            <div class="circle">3</div>
            <h3>Receive Recommendation</h3>
            <p>View your Top 3 recommended degree programs.</p>
        </div>
        <div class="arrow"><i class="fa-solid fa-arrow-right"></i></div>
        
        <div class="step">
            <div class="circle">4</div>
            <h3>Select Degree</h3>
            <p>Compare programs before choosing your preferred degree.</p>
        </div>
        <div class="arrow"><i class="fa-solid fa-arrow-right"></i></div>
        
        <div class="step">
            <div class="circle">5</div>
            <h3>Prepare with AI</h3>
            <p>Continue learning using the AI Academic Companion.</p>
        </div>
    </div>
</section>

<!-- ===========================
     DEGREE PROGRAMS
=========================== -->
<section class="degrees" id="degrees">
    <div class="section-title">
        <h2>Bachelor's Degree Programs</h2>
        <p>Explore the degree programs offered by Bulacan Polytechnic College.</p>
    </div>
    
    <div class="degree-grid">
        <div class="degree-card">
            <i class="fa-solid fa-laptop-code"></i>
            <h3>BS Information Systems</h3>
            <p>Focuses on information technology, business processes, databases, programming, and systems development.</p>
            <a href="auth/login.php">View Details <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        
        <div class="degree-card">
            <i class="fa-solid fa-chart-line"></i>
            <h3>BS Business Administration</h3>
            <p>Develops leadership, management, marketing, finance, and entrepreneurship skills.</p>
            <a href="auth/login.php">View Details <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        
        <div class="degree-card">
            <i class="fa-solid fa-chalkboard-user"></i>
            <h3>Bachelor of Secondary Education</h3>
            <p>Prepares future educators through professional teaching methods and educational foundations.</p>
            <a href="auth/login.php">View Details <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        
        <div class="degree-card">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <h3>Bachelor of Technology and Livelihood Education</h3>
            <p>Equips students with technical, vocational, and livelihood education competencies.</p>
            <a href="auth/login.php">View Details <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ===========================
     STATISTICS
=========================== -->
<section class="statistics">
    <div class="stat-card">
        <h2 data-target="500">0</h2>
        <p>Students Assisted</p>
    </div>
    <div class="stat-card">
        <h2 data-target="95">0</h2>
        <p>Recommendation Accuracy</p>
    </div>
    <div class="stat-card">
        <h2 data-target="4">0</h2>
        <p>Degree Programs</p>
    </div>
    <div class="stat-card">
        <h2 data-target="24">0</h2>
        <p>AI Academic Support</p>
    </div>
</section>

<!-- ===========================
     CALL TO ACTION
=========================== -->
<section class="cta">
    <div class="cta-content">
        <h2>Ready to Discover Your Future?</h2>
        <p>Start your college planning journey today with FuturePath and discover the bachelor's degree program that best matches your strengths, interests, and career aspirations.</p>
        <a href="auth/login.php" class="btn-primary">
            <i class="fa-solid fa-rocket"></i> Get Started
        </a>
    </div>
</section>

<!-- ===========================
     CONTACT
=========================== -->
<section class="contact" id="contact">
    <div class="section-title">
        <h2>Contact Us</h2>
        <p>We'd love to hear from you. Reach out for inquiries or assistance.</p>
    </div>
    
    <div class="contact-container">
        <div class="contact-info">
            <h3>Bulacan Polytechnic College</h3>
            <p><i class="fa-solid fa-location-dot"></i> Bulacan Polytechnic College, Philippines</p>
            <p><i class="fa-solid fa-envelope"></i> admissions@bpc.edu.ph</p>
            <p><i class="fa-solid fa-phone"></i> (+63) XXX-XXX-XXXX</p>
            <p><i class="fa-solid fa-clock"></i> Mon - Fri: 8:00 AM - 5:00 PM</p>
        </div>
        
        <form class="contact-form" id="contactForm">
            <div class="form-message"></div>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-paper-plane"></i> Send Message
            </button>
        </form>
    </div>
</section>

<!-- ===========================
     FOOTER
=========================== -->
<footer>
    <div class="footer-container">
        <div class="footer-about">
            <h2><i class="fa-solid fa-graduation-cap"></i> FuturePath</h2>
            <p>AI-Powered Academic and Career Decision Support System for College Planning developed to assist prospective students of Bulacan Polytechnic College.</p>
        </div>
        
        <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#degrees">Degree Programs</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
        
        <div class="footer-social">
            <h3>Follow Us</h3>
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
    
    <div class="copyright">
        <p>© <?= date('Y') ?> FuturePath. All Rights Reserved. | Bulacan Polytechnic College</p>
    </div>
</footer>

<!-- JavaScript -->
<script src="<?= BASE_URL ?>assets/js/landing.js"></script>

</body>
</html>
