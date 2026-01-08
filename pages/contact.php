<?php

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Contact Us - RTC";
$currentPage = "contact";
$additionalCSS = ["contact.css"];
$additionalJS = ["event.js", "header-auth.js"];

// Initialize variables for form
$name = $email = $subject = $message = "";
$successMessage = "";
$errorMessage = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $errorMessage = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Invalid email format";
    } else {
        // In a real application, you would send an email here
        // For now, we'll just simulate a successful submission
        $successMessage = "Thank you for your message! We will get back to you soon.";

        // Clear form data after successful submission
        $name = $email = $subject = $message = "";
    }
}

// Include header
$currentPage = "contact";
require_once __DIR__ . '/../includes/check_mentor_header.php';

?>

<section class="page-hero">
    <div class="bg-shapes">
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>
    </div>

    <div class="page-hero-container">
        <h1 class="page-title">Contact <span>Us</span></h1>
        <p class="page-description">Have questions or want to learn more about RTC? We're here to help! Reach out to our team using any of the contact methods below.</p>
    </div>

    <svg class="hero-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" fill="#ffffff">
        <path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z"></path>
    </svg>
</section>

<section class="contact-section">
    <div class="section-container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Contact Information</h2>
                <div class="contact-card">
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="contact-text">
                            <h3>Our Location</h3>
                            <p>123 Tech Campus Drive<br>San Francisco, CA 94105</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-text">
                            <h3>Phone Number</h3>
                            <p>+1 (555) 123-4567</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <div class="contact-text">
                            <h3>Email Address</h3>
                            <p>info@rtcommunity.org</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">🕒</div>
                        <div class="contact-text">
                            <h3>Office Hours</h3>
                            <p>Monday - Friday: 9:00 AM - 5:00 PM<br>Saturday & Sunday: Closed</p>
                        </div>
                    </div>
                </div>

                <div class="social-section">
                    <h2>Connect With Us</h2>
                    <p class="social-text">Follow us on social media to stay updated with our latest events, news, and community highlights. Join our growing network and be part of the conversation!</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon">f</a>
                        <a href="#" class="social-icon">t</a>
                        <a href="#" class="social-icon">in</a>
                        <a href="#" class="social-icon">ig</a>
                        <a href="#" class="social-icon">yt</a>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send Us a Message</h2>

                <?php if (!empty($successMessage)): ?>
                    <div class="success-message" style="background-color: #4CAF50; color: white; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                        <?= $successMessage ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errorMessage)): ?>
                    <div class="error-message" style="background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                        <?= $errorMessage ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" id="name" name="name" class="form-input" placeholder="Enter your name" value="<?= $name ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" value="<?= $email ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-input" placeholder="What is this regarding?" value="<?= $subject ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="How can we help you?" required><?= $message ?></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include_once "../includes/footer.php";
?>