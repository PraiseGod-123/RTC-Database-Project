<?php
session_start();
//require_once '../includes/header.php';
$currentPage = "events";
require_once '../includes/check_mentor_header.php';
require_once '../includes/auth_check.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php?redirect=events.php');
    exit;
}

// Check if event ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: events.php');
    exit;
}

$event_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Connect to database
require_once __DIR__ . '/../config/database.php';
$db = getDBConnection();

// Get event details
$eventQuery = "SELECT * FROM Events WHERE event_id = ?";
$stmt = $db->prepare($eventQuery);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$eventResult = $stmt->get_result();

if ($eventResult->num_rows === 0) {
    // Event not found
    header('Location: events.php');
    exit;
}

$event = $eventResult->fetch_assoc();
$stmt->close();

// Check if user is already registered
$checkRegQuery = "SELECT COUNT(*) as count FROM EventRegistrations 
                 WHERE event_id = ? AND user_id = ?";
$stmt = $db->prepare($checkRegQuery);
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$regResult = $stmt->get_result();
$regCount = $regResult->fetch_assoc();
$isRegistered = ($regCount['count'] > 0);
$stmt->close();

if ($isRegistered) {
    $_SESSION['message'] = 'You are already registered for this event.';
    header('Location: event_details.php?id=' . $event_id);
    exit;
}

// Check if event is at capacity
$countQuery = "SELECT COUNT(*) as count FROM EventRegistrations WHERE event_id = ?";
$stmt = $db->prepare($countQuery);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$countResult = $stmt->get_result();
$countData = $countResult->fetch_assoc();
$registrationCount = $countData['count'];
$stmt->close();

if ($event['max_participants'] && $registrationCount >= $event['max_participants']) {
    $_SESSION['message'] = 'This event is at full capacity.';
    header('Location: event_details.php?id=' . $event_id);
    exit;
}

// Check if event date has passed
if ($event['event_date'] < date('Y-m-d H:i:s')) {
    $_SESSION['message'] = 'This event has already taken place.';
    header('Location: event_details.php?id=' . $event_id);
    exit;
}

// Get user data
$userQuery = "SELECT * FROM Users WHERE user_id = ?";
$stmt = $db->prepare($userQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$stmt->close();

// Handle form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $dietary = isset($_POST['dietary']) ? $_POST['dietary'] : 'none';
    $dietaryOther = ($dietary === 'other' && isset($_POST['dietaryOther'])) ? $_POST['dietaryOther'] : '';
    $specialRequirements = isset($_POST['specialRequirements']) ? $_POST['specialRequirements'] : '';

    // Check terms agreement
    if (!isset($_POST['termsConditions'])) {
        $error = 'You must agree to the terms and conditions to register.';
    } else {
        // Add some additional details in registration data
        $additionalInfo = json_encode([
            'phone' => $phone,
            'dietary' => $dietary === 'other' ? $dietaryOther : $dietary,
            'specialRequirements' => $specialRequirements
        ]);

        // Process registration
        $insertQuery = "INSERT INTO EventRegistrations (event_id, user_id, registration_date, additional_info) 
                       VALUES (?, ?, NOW(), ?)";
        $stmt = $db->prepare($insertQuery);
        $stmt->bind_param("iis", $event_id, $user_id, $additionalInfo);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'You have successfully registered for ' . $event['title'] . '.';
            header('Location: event_details.php?id=' . $event_id);
            exit;
        } else {
            $error = 'There was an error processing your registration. Please try again. Error: ' . $db->error;
        }

        $stmt->close();
    }
}
?>
<div class="registration-container">
    <div class="registration-header">
        <h1>Event Registration</h1>
        <div class="event-info">
            <div class="event-badge <?php echo strtolower($event['category']); ?>"><?php echo ucfirst($event['category']); ?></div>
            <h2 id="eventTitle"><?php echo $event['title']; ?></h2>
            <div class="event-details">
                <div class="event-detail">
                    <span class="detail-icon">📅</span>
                    <span id="eventDate"><?php echo date('F j, Y', strtotime($event['event_date'])); ?></span>
                </div>
                <div class="event-detail">
                    <span class="detail-icon">📍</span>
                    <span id="eventLocation"><?php echo $event['location']; ?></span>
                </div>
                <div class="event-detail">
                    <span class="detail-icon">🕒</span>
                    <span id="eventTime"><?php echo date('g:i A', strtotime($event['event_date'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="registration-form-container">
        <form id="registrationForm" class="registration-form" method="POST" action="">
            <h3>Personal Information</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-group">
                <div class="form-field">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName" value="<?php echo $user['firstName']; ?>" required readonly>
                </div>
                <div class="form-field">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastName" value="<?php echo $user['lastName']; ?>" required readonly>
                </div>
            </div>

            <div class="form-group">
                <div class="form-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required readonly>
                </div>
                <div class="form-field">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo isset($user['phone']) ? $user['phone'] : ''; ?>" required>
                </div>
            </div>

            <div class="form-field full-width">
                <label for="dietary">Dietary Requirements</label>
                <select id="dietary" name="dietary">
                    <option value="none">None</option>
                    <option value="vegetarian">Vegetarian</option>
                    <option value="vegan">Vegan</option>
                    <option value="gluten-free">Gluten-Free</option>
                    <option value="other">Other (Please specify)</option>
                </select>
            </div>

            <div class="form-field full-width dietary-other" style="display: none;">
                <label for="dietaryOther">Please specify dietary requirements</label>
                <input type="text" id="dietaryOther" name="dietaryOther">
            </div>

            <div class="form-field full-width">
                <label for="specialRequirements">Special Requirements or Accessibility Needs</label>
                <textarea id="specialRequirements" name="specialRequirements" rows="3"></textarea>
            </div>

            <div class="form-field checkbox-field">
                <input type="checkbox" id="termsConditions" name="termsConditions" required>
                <label for="termsConditions">I agree to the <a href="#">Terms and Conditions</a></label>
            </div>

            <div class="form-actions">
                <a href="event_details.php?id=<?php echo $event_id; ?>" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Complete Registration</button>
            </div>

            <!-- Hidden field to store event ID -->
            <input type="hidden" id="eventId" name="eventId" value="<?php echo $event_id; ?>">
        </form>
    </div>
</div>

<script>
    // Show/hide dietary other field based on selection
    document.getElementById('dietary').addEventListener('change', function() {
        if (this.value === 'other') {
            document.querySelector('.dietary-other').style.display = 'block';
        } else {
            document.querySelector('.dietary-other').style.display = 'none';
        }
    });
</script>