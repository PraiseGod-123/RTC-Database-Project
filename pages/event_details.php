<?php
session_start();
//require_once '../includes/header.php';
$currentPage = "events";
require_once '../includes/check_mentor_header.php';

// Check if event ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: events.php');
    exit;
}

$event_id = $_GET['id'];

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

// Check if user is logged in
$userLoggedIn = isset($_SESSION['user_id']);
$isRegistered = false;

if ($userLoggedIn) {
    // Check if user is registered for this event
    $checkRegQuery = "SELECT COUNT(*) as count FROM EventRegistrations 
                     WHERE event_id = ? AND user_id = ?";
    $stmt = $db->prepare($checkRegQuery);
    $stmt->bind_param("ii", $event_id, $_SESSION['user_id']);
    $stmt->execute();
    $regResult = $stmt->get_result();
    $regCount = $regResult->fetch_assoc();
    $isRegistered = ($regCount['count'] > 0);
    $stmt->close();
}

// Get registration count
$countQuery = "SELECT COUNT(*) as count FROM EventRegistrations WHERE event_id = ?";
$stmt = $db->prepare($countQuery);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$countResult = $stmt->get_result();
$countData = $countResult->fetch_assoc();
$registrationCount = $countData['count'];
$stmt->close();

// Get event creator info
$creatorQuery = "SELECT firstName, lastName, profile_picture FROM Users WHERE user_id = ?";
$stmt = $db->prepare($creatorQuery);
$stmt->bind_param("i", $event['created_by']);
$stmt->execute();
$creatorResult = $stmt->get_result();
$creator = $creatorResult->fetch_assoc();
$stmt->close();
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <!-- Event Header -->
            <div class="event-header mb-4">
                <h1><?php echo $event['title']; ?></h1>
                <div class="event-meta">
                    <span class="badge badge-<?php echo $event['category']; ?>"><?php echo ucfirst($event['category']); ?></span>
                    <span class="event-date">
                        <i class="fas fa-calendar"></i>
                        <?php echo date('F j, Y', strtotime($event['event_date'])); ?> at
                        <?php echo date('g:i A', strtotime($event['event_date'])); ?>
                    </span>
                </div>
            </div>

            <!-- Event Image -->
            <?php if ($event['image'] && $event['image'] != 'default.jpg'): ?>
                <div class="event-image mb-4">
                    <img src="../uploads/events/<?php echo $event['image']; ?>" alt="<?php echo $event['title']; ?>" class="img-fluid rounded">
                </div>
            <?php endif; ?>

            <!-- Event Description -->
            <div class="event-description mb-4">
                <h3>About This Event</h3>
                <p><?php echo nl2br($event['event_description']); ?></p>
            </div>

            <!-- Event Details -->
            <div class="event-details mb-4">
                <h3>Event Details</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h5>Location</h5>
                                <p><?php echo $event['location']; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <div>
                                <h5>Attendees</h5>
                                <p><?php echo $registrationCount; ?> registered<?php echo $event['max_participants'] ? ' / ' . $event['max_participants'] . ' max' : ''; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Host -->
            <div class="event-host mb-4">
                <h3>Event Organizer</h3>
                <div class="host-info">
                    <div class="host-avatar">
                        <?php if (!empty($creator['profile_picture'])): ?>
                            <img src="<?php echo $creator['profile_picture']; ?>" alt="<?php echo $creator['firstName'] . ' ' . $creator['lastName']; ?>">
                        <?php else: ?>
                            <img src="../assets/img/default-avatar.jpg" alt="Default Avatar">
                        <?php endif; ?>
                    </div>
                    <div class="host-details">
                        <h5><?php echo $creator['firstName'] . ' ' . $creator['lastName']; ?></h5>
                        <p>Event Organizer</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Event Registration Card -->
            <div class="card registration-card">
                <div class="card-body">
                    <h3 class="card-title">Registration</h3>

                    <?php if ($event['event_date'] < date('Y-m-d H:i:s')): ?>
                        <div class="alert alert-warning">
                            This event has already taken place.
                        </div>
                    <?php elseif ($userLoggedIn): ?>
                        <?php if ($isRegistered): ?>
                            <div class="alert alert-success">
                                You're registered for this event!
                            </div>
                            <a href="../actions/event_actions.php?action=unregister&event_id=<?php echo $event_id; ?>" class="btn btn-outline-danger btn-block">Cancel Registration</a>
                        <?php else: ?>
                            <?php if ($event['max_participants'] && $registrationCount >= $event['max_participants']): ?>
                                <div class="alert alert-warning">
                                    This event is at full capacity.
                                </div>
                            <?php else: ?>
                                <div class="card-text mb-3">
                                    <p>Join this exciting event by registering below.</p>
                                </div>
                                <a href="event_registration.php?id=<?php echo $event_id; ?>" class="btn btn-primary btn-block">Register Now</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="card-text mb-3">
                            <p>Please login to register for this event.</p>
                        </div>
                        <a href="authentication/login.php?redirect=event_details.php?id=<?php echo $event_id; ?>" class="btn btn-primary btn-block">Login to Register</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Event Details Sidebar -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Event Summary</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-calendar-day"></i> <?php echo date('F j, Y', strtotime($event['event_date'])); ?></li>
                        <li><i class="fas fa-clock"></i> <?php echo date('g:i A', strtotime($event['event_date'])); ?></li>
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo $event['location']; ?></li>
                        <li><i class="fas fa-tag"></i> <?php echo ucfirst($event['category']); ?></li>
                    </ul>

                    <div class="share-buttons mt-3">
                        <h5>Share Event</h5>
                        <div class="social-share">
                            <a href="#" class="btn btn-sm btn-outline-primary"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-info"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>