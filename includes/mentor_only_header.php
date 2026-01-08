<?php
// This file should be placed in: /rtc/includes/mentor_only_header.php

// Prevent direct access to this file
if (!defined('RTC_ACCESS')) {
    header('Location: /'); // Redirect to home page
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'RTC - Rewriting The Code'; ?></title>

    <!-- CSS Files -->
    <link rel="stylesheet" href="/rtc/assets/css/home.css">
    <?php if (isset($additionalCSS)) {
        foreach ($additionalCSS as $css) { ?>
            <link rel="stylesheet" href="/rtc/assets/css/<?php echo $css; ?>">
    <?php }
    } ?>
</head>

<body>
    <!-- MENTOR-ONLY HEADER -->
    <header class="mentor-header">
        <div class="mentor-header-container">
            <div class="mentor-logo">
                <a href="home.php">RTC <span class="mentor-badge">MENTOR</span></a>
            </div>

            <button class="mentor-mobile-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="mentor-nav">
                <ul class="mentor-menu">
                    <li><a href="/rtc/pages/home.php" class="mentor-menu-item <?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="/rtc/pages/home.php#about" class="mentor-menu-item <?php echo $currentPage === 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="/rtc/pages/events.php" class="mentor-menu-item <?php echo $currentPage === 'events' ? 'active' : ''; ?>">Events</a></li>
                    <li><a href="/rtc/pages/mentors.php" class="mentor-menu-item <?php echo $currentPage === 'mentors' ? 'active' : ''; ?>">Mentors</a></li>
                    <li><a href="/rtc/pages/contact.php" class="mentor-menu-item <?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>

            <a href="profile.php" class="mentor-profile">
                <?php if (!empty($mentorData['profile_picture']) && $mentorData['profile_picture'] != 'default.jpg'): ?>
                    <img src="/rtc/uploads/profiles/<?php echo $mentorData['profile_picture']; ?>" alt="Profile" class="mentor-avatar">
                <?php else: ?>
                    <img src="/rtc/assets/img/default-profile.jpg" alt="Profile" class="mentor-avatar">
                <?php endif; ?>
                <span class="mentor-name">Hello <?php echo $userData['firstName']; ?></span>
            </a>
        </div>
    </header>

    <style>
        /* Mentor-Only Header Styles */
        .mentor-header {
            background-color: #141E61;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .mentor-header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .mentor-logo a {
            color: #FFC107;
            font-size: 2rem;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .mentor-badge {
            font-size: 0.8rem;
            background-color: #FFC107;
            color: #141E61;
            padding: 4px 8px;
            border-radius: 20px;
            margin-left: 8px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .mentor-nav {
            display: flex;
            align-items: center;
        }

        .mentor-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .mentor-menu-item {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            font-size: 1rem;
        }

        .mentor-menu-item:hover {
            color: #FFC107;
        }

        .mentor-menu-item.active {
            color: #FFC107;
        }

        .mentor-menu-item.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 1.5rem;
            right: 1.5rem;
            height: 3px;
            background-color: #FFC107;
            border-radius: 3px;
        }

        .mentor-profile {
            display: flex;
            align-items: center;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .mentor-profile:hover {
            opacity: 0.9;
        }

        .mentor-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
            border: 2px solid #FFC107;
            transition: all 0.3s ease;
        }

        .mentor-profile:hover .mentor-avatar {
            transform: scale(1.1);
        }

        .mentor-name {
            white-space: nowrap;
        }

        .mentor-mobile-toggle {
            display: none;
            cursor: pointer;
            width: 30px;
            height: 24px;
            position: relative;
            z-index: 100;
        }

        .mentor-mobile-toggle span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: white;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .mentor-mobile-toggle span:nth-child(1) {
            top: 0;
        }

        .mentor-mobile-toggle span:nth-child(2) {
            top: 10px;
        }

        .mentor-mobile-toggle span:nth-child(3) {
            top: 20px;
        }

        .mentor-mobile-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(7px, 7px);
        }

        .mentor-mobile-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .mentor-mobile-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        /* Core styles needed for home page - ensure basic layout works */
        body {
            font-family: 'Mulish', sans-serif;
            margin: 0;
            padding: 80px 0 0 0;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        section {
            padding: 60px 0;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .mentor-mobile-toggle {
                display: block;
            }

            .mentor-nav {
                position: fixed;
                top: 70px;
                left: 0;
                width: 100%;
                height: 0;
                background-color: #141E61;
                overflow: hidden;
                transition: height 0.3s ease;
                z-index: 999;
            }

            .mentor-nav.active {
                height: calc(100vh - 70px);
            }

            .mentor-menu {
                flex-direction: column;
                padding: 20px;
            }

            .mentor-menu li {
                margin: 15px 0;
            }

            .mentor-menu-item {
                font-size: 1.2rem;
            }

            .mentor-menu-item.active::after {
                display: none;
            }
        }
    </style>

    <script>
        // Mentor header JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.querySelector('.mentor-mobile-toggle');
            const mentorNav = document.querySelector('.mentor-nav');

            if (mobileToggle && mentorNav) {
                mobileToggle.addEventListener('click', function() {
                    this.classList.toggle('active');
                    mentorNav.classList.toggle('active');
                });

                // Close menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (mentorNav.classList.contains('active') &&
                        !e.target.closest('.mentor-nav') &&
                        !e.target.closest('.mentor-mobile-toggle')) {
                        mentorNav.classList.remove('active');
                        mobileToggle.classList.remove('active');
                    }
                });
            }
        });
    </script>