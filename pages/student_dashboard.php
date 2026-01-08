<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit;
}

// Connect to database
require_once __DIR__ . '/../config/database.php';
$db = getDBConnection();

// Get user data from database
$userId = $_SESSION['user_id'];
$userQuery = "SELECT * FROM Users WHERE user_id = ?";
$stmt = $db->prepare($userQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$userData = $userResult->fetch_assoc();
$stmt->close();

// Check if user is a student/mentee
if ($userData['user_role'] !== 'Mentee') {
    // Redirect to appropriate dashboard if not a mentee
    if ($userData['user_role'] === 'Mentor') {
        header('Location: admin/mentors_dashboard.php');
    } else {
        header('Location: home.php');
    }
    exit;
}

// Initialize variables to avoid undefined variable errors
$hasMentor = false;
$currentMentor = null;
$menteeData = null;
$upcomingMeetings = [];
$meetingsCount = 0;
$pastMeetingsCount = 0;
$eventsCount = 0;

// Get mentee data - wrapped in try-catch to handle potential errors
try {
    $menteeQuery = "SELECT * FROM Mentees WHERE user_id = ?";
    $stmt = $db->prepare($menteeQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $menteeResult = $stmt->get_result();
    $menteeData = $menteeResult->fetch_assoc();
    $stmt->close();

    // Get current mentor information
    $currentMentorQuery = "SELECT mm.*, u.user_id as mentor_id, u.firstName, u.lastName, u.email, u.profile_picture, m.years_of_experience, m.bio
                         FROM MentorshipMatches mm 
                         JOIN Users u ON mm.mentor_id = u.user_id
                         JOIN Mentors m ON u.user_id = m.user_id
                         WHERE mm.mentee_id = ? AND mm.status = 'active'";
    $stmt = $db->prepare($currentMentorQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $currentMentorResult = $stmt->get_result();
    $currentMentor = $currentMentorResult->fetch_assoc();
    $hasMentor = ($currentMentorResult->num_rows > 0);
    $stmt->close();

    // Check if Meetings table exists to avoid errors
    $tableCheckQuery = "SHOW TABLES LIKE 'Meetings'";
    $tableResult = $db->query($tableCheckQuery);
    $meetingsTableExists = ($tableResult && $tableResult->num_rows > 0);

    if ($meetingsTableExists) {
        // Fetch upcoming meetings with mentor
        $meetingsQuery = "SELECT * FROM Meetings 
                        WHERE (mentee_id = ? OR attendees LIKE ?) 
                        AND meeting_date >= CURDATE() 
                        ORDER BY meeting_date ASC 
                        LIMIT 5";
        $searchPattern = '%"' . $userId . '"%'; // For JSON array of attendees
        $stmt = $db->prepare($meetingsQuery);
        $stmt->bind_param("is", $userId, $searchPattern);
        $stmt->execute();
        $meetingsResult = $stmt->get_result();
        $upcomingMeetings = [];
        while ($meeting = $meetingsResult->fetch_assoc()) {
            $upcomingMeetings[] = $meeting;
        }
        $meetingsCount = count($upcomingMeetings);
        $stmt->close();

        // Get past meetings count
        $pastMeetingsQuery = "SELECT COUNT(*) as count FROM Meetings 
                            WHERE (mentee_id = ? OR attendees LIKE ?) 
                            AND meeting_date < CURDATE()";
        $stmt = $db->prepare($pastMeetingsQuery);
        $stmt->bind_param("is", $userId, $searchPattern);
        $stmt->execute();
        $pastMeetingsResult = $stmt->get_result();
        $pastMeetingsData = $pastMeetingsResult->fetch_assoc();
        $pastMeetingsCount = $pastMeetingsData['count'];
        $stmt->close();
    }

    // Get registered events count
    $eventsQuery = "SELECT COUNT(*) as count FROM EventRegistrations WHERE user_id = ?";
    $stmt = $db->prepare($eventsQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $eventsResult = $stmt->get_result();
    $eventsData = $eventsResult->fetch_assoc();
    $eventsCount = $eventsData['count'];
    $stmt->close();
} catch (Exception $e) {
    // Log error instead of displaying it directly
    error_log("Error in student_dashboard.php: " . $e->getMessage());
    // Continue with default values
}

// For demo purposes, if no meetings exist in the database, create sample data
if (empty($upcomingMeetings)) {
    $upcomingMeetings = [
        [
            'meeting_id' => 1,
            'title' => 'Career Planning Session',
            'meeting_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'location' => 'Zoom Meeting',
            'status' => 'scheduled'
        ],
        [
            'meeting_id' => 2,
            'title' => 'Resume Review',
            'meeting_date' => date('Y-m-d H:i:s', strtotime('+1 week')),
            'location' => 'Google Meet',
            'status' => 'scheduled'
        ]
    ];
    $meetingsCount = count($upcomingMeetings);
}

// For demo purposes, set sample counts if not available
if ($pastMeetingsCount == 0) $pastMeetingsCount = 5;
if ($eventsCount == 0) $eventsCount = 3;

// Process remove mentor action
if (isset($_POST['action']) && $_POST['action'] === 'remove_mentor' && isset($_POST['mentor_id'])) {
    $mentorId = $_POST['mentor_id'];

    // Update mentorship status to 'ended'
    $endMentorshipQuery = "UPDATE MentorshipMatches SET status = 'ended' 
                          WHERE mentee_id = ? AND mentor_id = ? AND status = 'active'";
    $stmt = $db->prepare($endMentorshipQuery);
    $stmt->bind_param("ii", $userId, $mentorId);

    if ($stmt->execute()) {
        // Redirect to refresh the page
        header('Location: student_dashboard.php?success=Mentor relationship has been ended successfully.');
        exit;
    } else {
        $error = "Failed to remove mentor. Please try again.";
    }
    $stmt->close();
}

// Set page title and current page for header
$pageTitle = "Student Dashboard - RTC";
$currentPage = "dashboard";
$additionalCSS = ["dashboard.css"];
$additionalJS = ["dashboard.js"];

// Include header
include_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-container">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Sidebar -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-header">
            <div class="user-info">
                <div class="user-avatar-lg">
                    <?php if (!empty($userData['profile_picture']) && $userData['profile_picture'] != 'default.jpg'): ?>
                        <img src="/rtc/uploads/profiles/<?php echo $userData['profile_picture']; ?>" alt="<?php echo $userData['firstName'] . ' ' . $userData['lastName']; ?>">
                    <?php else: ?>
                        <img src="/rtc/assets/img/default-profile.jpg" alt="Default Profile">
                    <?php endif; ?>
                </div>
                <div class="user-details">
                    <h2 class="user-name"><?php echo $userData['firstName'] . ' ' . $userData['lastName']; ?></h2>
                    <p class="user-email"><?php echo $userData['email']; ?></p>
                </div>
            </div>
        </div>
        <nav class="sidebar-menu">
            <a href="#dashboard" class="sidebar-item active">
                <i class="fas fa-tachometer-alt">📊</i>
                <span>Dashboard</span>
            </a>
            <a href="profile.php" class="sidebar-item">
                <i class="fas fa-user">👤</i>
                <span>My Profile</span>
            </a>
            <a href="events.php" class="sidebar-item">
                <i class="fas fa-calendar-alt">📅</i>
                <span>Events</span>
            </a>
            <a href="mentorship.php" class="sidebar-item">
                <i class="fas fa-user-graduate">🎓</i>
                <span>Find Mentors</span>
            </a>
            <div class="sidebar-divider"></div>
            <a href="#settings" class="sidebar-item">
                <i class="fas fa-cog">⚙️</i>
                <span>Settings</span>
            </a>
            <a href="authentication/logout.php" class="sidebar-item">
                <i class="fas fa-sign-out-alt">🚪</i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="page-header">
            <h1>Welcome, <?php echo $userData['firstName']; ?>!</h1>
            <p class="date"><?php echo date('l, F j, Y'); ?></p>
        </div>

        <!-- Dashboard Overview Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-user-tie">👨‍🏫</i>
                </div>
                <div class="card-content">
                    <h3>My Mentor</h3>
                    <p class="card-value"><?php echo $hasMentor ? '1' : '0'; ?></p>
                </div>
                <a href="<?php echo $hasMentor ? '#my-mentor' : 'mentorship.php'; ?>" class="card-link">
                    <?php echo $hasMentor ? 'View Details' : 'Find a Mentor'; ?>
                </a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-calendar-check">📆</i>
                </div>
                <div class="card-content">
                    <h3>Upcoming Meetings</h3>
                    <p class="card-value"><?php echo $meetingsCount; ?></p>
                </div>
                <a href="#meetings" class="card-link">View Meetings</a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-handshake">🤝</i>
                </div>
                <div class="card-content">
                    <h3>Past Sessions</h3>
                    <p class="card-value"><?php echo $pastMeetingsCount; ?></p>
                </div>
                <a href="#history" class="card-link">View History</a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-calendar-day">🎟️</i>
                </div>
                <div class="card-content">
                    <h3>Registered Events</h3>
                    <p class="card-value"><?php echo $eventsCount; ?></p>
                </div>
                <a href="events.php" class="card-link">View Events</a>
            </div>
        </div>

        <!-- Current Mentor Section -->
        <section class="dashboard-section" id="my-mentor">
            <div class="section-header">
                <h2>My Mentor</h2>
                <a href="mentorship.php" class="view-all">Find Mentors</a>
            </div>

            <?php if (!$hasMentor): ?>
                <div class="empty-state">
                    <p>You don't have a mentor assigned yet. <a href="mentorship.php">Find a mentor</a> to help guide your tech journey!</p>
                </div>
            <?php else: ?>
                <div class="mentor-profile-card">
                    <div class="mentor-header">
                        <div class="field-badge tech">Tech</div>
                        <img src="<?php echo !empty($currentMentor['profile_picture']) && $currentMentor['profile_picture'] != 'default.jpg'
                                        ? '/rtc/uploads/profiles/' . $currentMentor['profile_picture']
                                        : '/rtc/assets/img/default-profile.jpg'; ?>"
                            alt="<?php echo $currentMentor['firstName'] . ' ' . $currentMentor['lastName']; ?>"
                            class="mentor-avatar">
                        <h3 class="mentor-name"><?php echo $currentMentor['firstName'] . ' ' . $currentMentor['lastName']; ?></h3>
                        <p class="mentor-title">Mentor • <?php echo $currentMentor['years_of_experience']; ?> years experience</p>
                    </div>
                    <div class="mentor-body">
                        <div class="mentor-section">
                            <h4>About</h4>
                            <p><?php echo htmlspecialchars($currentMentor['bio']); ?></p>
                        </div>
                        <div class="mentor-section">
                            <h4>Contact</h4>
                            <p><strong>Email:</strong> <?php echo $currentMentor['email']; ?></p>
                        </div>
                    </div>
                    <div class="mentor-footer">
                        <form method="POST" action="" onsubmit="return confirm('Are you sure you want to end this mentorship?');">
                            <input type="hidden" name="action" value="remove_mentor">
                            <input type="hidden" name="mentor_id" value="<?php echo $currentMentor['mentor_id']; ?>">
                            <button type="submit" class="remove-mentor-btn">End Mentorship</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- Upcoming Meetings Section -->
        <section class="dashboard-section" id="meetings">
            <div class="section-header">
                <h2>Upcoming Meetings</h2>
                <a href="#" class="view-all">Schedule Meeting</a>
            </div>

            <?php if (empty($upcomingMeetings)): ?>
                <div class="empty-state">
                    <p>You don't have any upcoming meetings scheduled.</p>
                </div>
            <?php else: ?>
                <div class="dashboard-events">
                    <?php foreach ($upcomingMeetings as $meeting): ?>
                        <div class="event-item">
                            <div class="event-date">
                                <span class="event-day"><?php echo date('d', strtotime($meeting['meeting_date'])); ?></span>
                                <span class="event-month"><?php echo date('M', strtotime($meeting['meeting_date'])); ?></span>
                            </div>
                            <div class="event-details">
                                <h3 class="event-title"><?php echo $meeting['title']; ?></h3>
                                <p class="event-info">
                                    <span><i class="fas fa-map-marker-alt">📍</i> <?php echo $meeting['location']; ?></span>
                                    <span><i class="fas fa-clock">🕒</i> <?php echo date('h:i A', strtotime($meeting['meeting_date'])); ?></span>
                                </p>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn-outline">Join Meeting</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Learning Progress Section -->
        <section class="dashboard-section">
            <div class="section-header">
                <h2>My Learning Progress</h2>
            </div>

            <div class="progress-container">
                <div class="progress-item">
                    <div class="progress-header">
                        <h3>Technical Skills Development</h3>
                        <span class="progress-percentage">65%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 65%;"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-header">
                        <h3>Career Readiness</h3>
                        <span class="progress-percentage">40%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 40%;"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-header">
                        <h3>Professional Network Building</h3>
                        <span class="progress-percentage">85%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 85%;"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

<style>
    /* Additional Styles for Student Dashboard */
    .empty-state {
        background-color: var(--light-gray);
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        color: var(--text-gray);
    }

    .empty-state a {
        color: var(--blue);
        font-weight: 600;
        text-decoration: none;
    }

    .empty-state a:hover {
        text-decoration: underline;
    }

    .mentor-profile-card {
        background-color: var(--white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
    }

    .mentor-profile-card .mentor-header {
        padding: 2rem;
        text-align: center;
        position: relative;
        background: linear-gradient(135deg, var(--navy-blue), var(--blue));
        color: var(--white);
    }

    .mentor-profile-card .field-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--white);
        background-color: rgba(61, 108, 185, 0.7);
    }

    .mentor-profile-card .mentor-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 1.5rem;
        border: 4px solid rgba(255, 255, 255, 0.2);
    }

    .mentor-profile-card .mentor-name {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .mentor-profile-card .mentor-title {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 1rem;
    }

    .mentor-profile-card .mentor-body {
        padding: 1.5rem;
    }

    .mentor-section {
        margin-bottom: 1.5rem;
    }

    .mentor-section h4 {
        font-size: 1.1rem;
        color: var(--navy-blue);
        margin-bottom: 0.8rem;
        font-weight: 700;
    }

    .mentor-section p {
        font-size: 0.95rem;
        line-height: 1.6;
        color: var(--text-gray);
    }

    .mentor-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--light-gray);
        text-align: center;
    }

    .remove-mentor-btn {
        display: inline-block;
        padding: 0.7rem 1.5rem;
        background-color: var(--danger);
        color: var(--white);
        font-weight: 600;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .remove-mentor-btn:hover {
        background-color: #d32f2f;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Progress Bar Styles */
    .progress-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .progress-item {
        background-color: var(--white);
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .progress-header h3 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--navy-blue);
    }

    .progress-percentage {
        font-weight: 700;
        color: var(--blue);
    }

    .progress-bar {
        height: 12px;
        background-color: var(--light-gray);
        border-radius: 6px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--blue), var(--yellow));
        border-radius: 6px;
        transition: width 0.5s ease;
    }

    /* Alert Messages */
    .alert {
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>