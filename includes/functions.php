
<?php
// Helper functions

// Get user profile picture
function getUserProfilePicture($userId)
{
    $conn = getDBConnection();

    // Get user profile picture from database
    $stmt = $conn->prepare("SELECT profile_picture FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!empty($row['profile_picture']) && $row['profile_picture'] != 'default.jpg') {
            return '/rtc/uploads/profiles/' . $row['profile_picture'];
        }
    }

    // Return default profile picture if none is set
    return '/rtc/assets/img/default-profile.jpg';
}

// Sanitize input data
function sanitizeInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Redirect if not logged in
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: /rtc/pages/authentication/login.php');
        exit;
    }
}

// Format date
function formatDate($dateString, $format = 'M d, Y')
{
    $date = new DateTime($dateString);
    return $date->format($format);
}

// Get user role
function getUserRole($userId)
{
    $conn = getDBConnection();

    $stmt = $conn->prepare("SELECT user_role FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['user_role'];
    }

    return null;
}

// Check if user is a mentor
function isMentor($userId)
{
    $conn = getDBConnection();

    $stmt = $conn->prepare("SELECT 1 FROM Mentors WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0;
}

// Check if user is a mentee
function isMentee($userId)
{
    $conn = getDBConnection();

    $stmt = $conn->prepare("SELECT 1 FROM Mentees WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0;
}
?>