<?php
session_start();

$pageTitle = "Home - RTC";
$currentPage = "home";
$additionalCSS = ["home.css"];
$additionalJS = ["home.js"];


//require_once '../includes/header.php';
require_once '../includes/check_mentor_header.php';


// Connect to database
$db = getDBConnection();

// Determine if user is logged in
$userLoggedIn = isset($_SESSION['user_id']);

// Get stats for mission section
$statsQuery = "SELECT 
                (SELECT COUNT(*) FROM Users) as total_users,
                (SELECT COUNT(*) FROM Events) as total_events,
                (SELECT COUNT(*) FROM Mentors) as total_mentors";
$statsResult = $db->query($statsQuery);
$stats = $statsResult ? $statsResult->fetch_assoc() : ['total_users' => 0, 'total_events' => 0, 'total_mentors' => 0];

// Get current user's name if logged in
$userName = "";
if ($userLoggedIn) {
    $userName = $_SESSION['user_firstname'];
}
?>

<!-- Hero Section with Diagonal Split -->
<section class="hero">
    <div class="animated-bg">
        <div class="bg-circle circle1"></div>
        <div class="bg-circle circle2"></div>
        <div class="bg-circle circle3"></div>
        <div class="animated-dots" id="dots-container"></div>
    </div>

    <!-- Adding the diagonal divider div to match structure in home.html -->
    <div class="diagonal-divider"></div>

    <div class="hero-content">
        <h1 class="hero-title">Welcome to <span>RTC</span></h1>
        <p class="hero-subtitle">Rewriting The Code (RTC) is a global community dedicated to empowering women and non-binary individuals in technology. We provide mentorship, educational resources, and career development opportunities to help our members thrive in tech careers.</p>
        <div class="cta-container">
            <?php if (!$userLoggedIn): ?>
                <a href="/rtc/pages/authentication/login.php" class="primary-btn">Get Started</a>
                <a href="#about" class="secondary-btn">Learn More</a>
            <?php else: ?>
                <a href="/rtc/pages/dashboard.php" class="primary-btn">Go to Dashboard</a>
                <a href="/rtc/pages/events.php" class="secondary-btn">Explore Events</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="hero-visual">
        <div class="rtc-logo">
            <span class="rtc-text">RTC</span>
        </div>
    </div>
</section>

<!-- About Us Section with Cards -->
<section class="about-section" id="about">
    <h2 class="section-title">About Us</h2>

    <div class="about-cards">
        <div class="about-card">
            <div class="card-icon">
                <img src="/rtc/assets/img/rocket-icon.png" alt="Innovation Icon">
            </div>
            <h3>Innovation</h3>
            <p>We foster innovation by providing resources, workshops, and hackathons that encourage creative problem-solving and technical skill development.</p>
            <a href="#" class="learn-more">Learn more →</a>
        </div>

        <div class="about-card">
            <div class="card-icon">
                <img src="/rtc/assets/img/community-icon.png" alt="Community Icon">
            </div>
            <h3>Community</h3>
            <p>Our vibrant community connects aspiring and established technologists, creating powerful networks that support personal and professional growth.</p>
            <a href="#" class="learn-more">Learn more →</a>
        </div>

        <div class="about-card">
            <div class="card-icon">
                <img src="/rtc/assets/img/star-icon.png" alt="Excellence Icon">
            </div>
            <h3>Excellence</h3>
            <p>We strive for excellence in all our programs, offering high-quality mentorship, industry-relevant education, and meaningful career opportunities.</p>
            <a href="#" class="learn-more">Learn more →</a>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="mission-section">
    <div class="mission-container">
        <div class="mission-content">
            <h2 class="section-title-left">Our Mission</h2>
            <p class="mission-text">At RTC, our mission is to close the gender gap in tech by empowering women and non-binary individuals through education, mentorship, and community. We believe in creating an inclusive environment where everyone can develop their skills, build meaningful connections, and achieve successful careers in technology.</p>

            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number">10,000+</div>
                    <div class="stat-label">Community Members</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Partner Companies</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Annual Events</div>
                </div>
            </div>
        </div>
        <div class="mission-image"></div>
    </div>
</section>


<!-- Footer is included via footer.php -->
<?php require_once '../includes/footer.php'; ?>