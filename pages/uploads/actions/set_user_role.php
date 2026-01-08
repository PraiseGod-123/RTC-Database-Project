<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_POST['user_role'])) {
    header('Location: ../role_selection.php');
    exit;
}

// Get user role from form
$userRole = $_POST['user_role'];

// Validate role
if ($userRole != 'Mentor' && $userRole != 'Mentee') {
    header('Location: ../role_selection.php');
    exit;
}

// Update user role in database
require_once __DIR__ . '/../../config/database.php';
$db = getDBConnection();

$userId = $_SESSION['user_id'];
$query = "UPDATE Users SET user_role = ? WHERE user_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param("si", $userRole, $userId);
$success = $stmt->execute();

if (!$success) {
    // Handle error
    $_SESSION['error'] = "Failed to update user role. Please try again.";
    header('Location: ../role_selection.php');
    exit;
}

// Create entry in appropriate role table
if ($userRole == 'Mentor') {
    // Check if mentor record already exists
    $checkQuery = "SELECT COUNT(*) as count FROM Mentors WHERE user_id = ?";
    $stmt = $db->prepare($checkQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['count'] == 0) {
        // Create mentor record
        $query = "INSERT INTO Mentors (user_id, years_of_experience, bio) VALUES (?, 0, '')";
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    }

    // Redirect to dashboard
    header('Location: ../dashboard.php');
} else {
    // Check if mentee record already exists
    $checkQuery = "SELECT COUNT(*) as count FROM Mentees WHERE user_id = ?";
    $stmt = $db->prepare($checkQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['count'] == 0) {
        // Create mentee record
        $query = "INSERT INTO Mentees (user_id, learning_goal) VALUES (?, '')";
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    }

    // Redirect to mentorship page for new users
    header('Location: ../mentorship.php?newuser=true');
}
exit;
