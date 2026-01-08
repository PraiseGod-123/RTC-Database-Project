<?php
session_start();
require_once '../includes/auth_check.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit;
}

// Connect to database
require_once __DIR__ . '/../config/database.php';
$db = getDBConnection();

// Check if user is a mentor
$userId = $_SESSION['user_id'];
$checkMentorQuery = "SELECT u.user_role FROM Users u WHERE u.user_id = ?";
$stmt = $db->prepare($checkMentorQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$userData = $userResult->fetch_assoc();

if ($userData['user_role'] !== 'Mentor') {
    // Redirect to home if not a mentor
    header('Location: home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $yearsExperience = isset($_POST['yearsExperience']) ? (int)$_POST['yearsExperience'] : 0;
    $mentorBio = isset($_POST['mentorBio']) ? trim($_POST['mentorBio']) : '';

    // Update mentor profile
    $updateQuery = "UPDATE Mentors SET years_of_experience = ?, bio = ? WHERE user_id = ?";
    $stmt = $db->prepare($updateQuery);
    $stmt->bind_param("isi", $yearsExperience, $mentorBio, $userId);

    if ($stmt->execute()) {
        // Optional: update specializations, availability, etc. in additional tables

        // Redirect back with success message
        header('Location: mentors.php?success=' . urlencode('Your mentor profile has been updated successfully!'));
        exit;
    } else {
        // Redirect back with error message
        header('Location: mentors.php?error=' . urlencode('Failed to update your profile. Please try again.'));
        exit;
    }
} else {
    // If not a POST request, redirect to mentors page
    header('Location: mentors.php');
    exit;
}
