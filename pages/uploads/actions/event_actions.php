<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/authentication/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$db = getDBConnection();

// Check action parameter
if (!isset($_GET['action'])) {
    header('Location: ../pages/events.php');
    exit;
}

$action = $_GET['action'];

// Event registration/unregistration
if ($action === 'register' && isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    // Check if event exists
    $eventQuery = "SELECT * FROM Events WHERE event_id = ?";
    $stmt = $db->prepare($eventQuery);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $eventResult = $stmt->get_result();

    if ($eventResult->num_rows === 0) {
        $_SESSION['error_message'] = 'Event not found.';
        header('Location: ../pages/events.php');
        exit;
    }

    $event = $eventResult->fetch_assoc();
    $stmt->close();

    // Check if user is already registered
    $checkQuery = "SELECT COUNT(*) as count FROM EventRegistrations 
                  WHERE event_id = ? AND user_id = ?";
    $stmt = $db->prepare($checkQuery);
    $stmt->bind_param("ii", $event_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if ($data['count'] > 0) {
        $_SESSION['error_message'] = 'You are already registered for this event.';
        header('Location: ../pages/event_details.php?id=' . $event_id);
        exit;
    }

    // Register for event
    $insertQuery = "INSERT INTO EventRegistrations (event_id, user_id, registration_date) 
                   VALUES (?, ?, NOW())";
    $stmt = $db->prepare($insertQuery);
    $stmt->bind_param("ii", $event_id, $user_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'You have successfully registered for ' . $event['title'] . '.';
    } else {
        $_SESSION['error_message'] = 'There was an error processing your registration.';
    }

    $stmt->close();
    header('Location: ../pages/event_details.php?id=' . $event_id);
    exit;
}

// Unregister from event
if ($action === 'unregister' && isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    // Check if event exists
    $eventQuery = "SELECT title FROM Events WHERE event_id = ?";
    $stmt = $db->prepare($eventQuery);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $eventResult = $stmt->get_result();

    if ($eventResult->num_rows === 0) {
        $_SESSION['error_message'] = 'Event not found.';
        header('Location: ../pages/events.php');
        exit;
    }

    $event = $eventResult->fetch_assoc();
    $stmt->close();

    // Delete registration
    $deleteQuery = "DELETE FROM EventRegistrations 
                   WHERE event_id = ? AND user_id = ?";
    $stmt = $db->prepare($deleteQuery);
    $stmt->bind_param("ii", $event_id, $user_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'You have successfully unregistered from ' . $event['title'] . '.';
    } else {
        $_SESSION['error_message'] = 'There was an error processing your request.';
    }

    $stmt->close();
    header('Location: ../pages/event_details.php?id=' . $event_id);
    exit;
}

// Default redirect if no valid action
header('Location: ../pages/events.php');
exit;
