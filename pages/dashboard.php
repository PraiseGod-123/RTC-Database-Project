<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit;
}

// Connect to database
require_once __DIR__ . '/../config/database.php';

try {
    $db = getDBConnection();

    // Get user data from database
    $userId = $_SESSION['user_id'];
    $userQuery = "SELECT * FROM Users WHERE user_id = ?";
    $stmt = $db->prepare($userQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult && $userResult->num_rows > 0) {
        $userData = $userResult->fetch_assoc();
        $stmt->close();

        // Check user role and redirect accordingly
        if ($userData['user_role'] === 'Mentor') {
            // Redirect to mentor dashboard
            header('Location: admin/mentors_dashboard.php');
            exit;
        } else if ($userData['user_role'] === 'Mentee') {
            // Redirect to student dashboard
            header('Location: student_dashboard.php');
            exit;
        } else {
            // No specific role, redirect to role selection
            header('Location: role_selection.php');
            exit;
        }
    } else {
        // User not found in database
        session_destroy();
        header('Location: authentication/login.php?error=Invalid user session');
        exit;
    }
} catch (Exception $e) {
    // Log the error
    error_log("Error in dashboard.php: " . $e->getMessage());

    // Display a user-friendly error message
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Error</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                padding: 40px;
                max-width: 800px;
                margin: 0 auto;
                line-height: 1.6;
            }
            .error-container {
                background-color: #f8d7da;
                color: #721c24;
                padding: 20px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
            .btn {
                display: inline-block;
                padding: 10px 20px;
                background-color: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 4px;
            }
        </style>
    </head>
    <body>
        <div class='error-container'>
            <h2>An error occurred</h2>
            <p>We encountered a problem while loading your dashboard. Please try again later.</p>
        </div>
        <a href='home.php' class='btn'>Return to Home Page</a>
    </body>
    </html>";
    exit;
}
