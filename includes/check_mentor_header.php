<?php
// Check if user is a mentor and include appropriate header
// This file should be placed in: /rtc/includes/check_mentor_header.php

// Ensure $currentPage is defined
if (!isset($currentPage)) {
    $currentPage = '';
}

// First check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Connect to the database if not already connected
    if (!isset($db)) {
        require_once __DIR__ . '/../config/database.php';
        $db = getDBConnection();
    }

    // Check user role
    $userId = $_SESSION['user_id'];
    $checkQuery = "SELECT user_role, firstName FROM Users WHERE user_id = ?";
    $stmt = $db->prepare($checkQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $userData = $result->fetch_assoc();

    // If user is a mentor, get mentor data and use mentor-only header
    if ($userData && $userData['user_role'] === 'Mentor') {
        // Store first name in session if not already there
        if (!isset($_SESSION['user_firstname'])) {
            $_SESSION['user_firstname'] = $userData['firstName'];
        }

        // Get mentor data
        $mentorQuery = "SELECT m.*, u.firstName, u.lastName, u.email, u.profile_picture 
                       FROM Mentors m
                       JOIN Users u ON m.user_id = u.user_id
                       WHERE m.user_id = ?";
        $stmt = $db->prepare($mentorQuery);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $mentorResult = $stmt->get_result();
        $mentorData = $mentorResult->fetch_assoc();

        // Define a constant to prevent direct access to the mentor header file
        if (!defined('RTC_ACCESS')) {
            define('RTC_ACCESS', true);
        }

        // Include the mentor-only header
        require_once __DIR__ . '/mentor_only_header.php';

        // Add additional CSS to fix home page for mentors
        if ($currentPage === 'home') {
            echo '<style>
                /* Fix for home page when viewed by mentors */
                .hero {
                    padding-top: 100px !important; /* Adjust based on mentor header height */
                }
                
                /* Ensure content doesn\'t overlap with fixed header */
                body {
                    padding-top: 70px !important;
                }
                
                /* Ensure hero section displays properly */
                .hero-content {
                    position: relative;
                    z-index: 10;
                }
                
                /* Adjust any other home-specific elements that might be affected */
                .about-section, 
                .mission-section {
                    position: relative;
                    z-index: 5;
                }
            </style>';
        }
    } else {
        // Not a mentor, use regular header
        require_once __DIR__ . '/header.php';
    }
} else {
    // Not logged in, use regular header
    require_once __DIR__ . '/header.php';
}
