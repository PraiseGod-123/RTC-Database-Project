<?php
session_start();
require_once '../../includes/auth_check.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

// Connect to database
require_once __DIR__ . '/../../config/database.php';
$db = getDBConnection();

// Check if user is a mentor
$userId = $_SESSION['user_id'];
$checkMentorQuery = "SELECT u.user_role, u.firstName, u.lastName FROM Users u WHERE u.user_id = ?";
$stmt = $db->prepare($checkMentorQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$userData = $userResult->fetch_assoc();

if ($userData['user_role'] !== 'Mentor') {
    // Redirect to home if not a mentor
    header('Location: ../home.php');
    exit;
}

// Get mentor information
$mentorQuery = "SELECT m.*, u.firstName, u.lastName, u.email, u.profile_picture 
                FROM Mentors m
                JOIN Users u ON m.user_id = u.user_id
                WHERE m.user_id = ?";
$stmt = $db->prepare($mentorQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$mentorResult = $stmt->get_result();
$mentorData = $mentorResult->fetch_assoc();

// Get pending mentorship requests
$pendingRequestsQuery = "SELECT mm.*, u.user_id as mentee_id, u.firstName, u.lastName, u.email, u.profile_picture 
                        FROM MentorshipMatches mm
                        JOIN Users u ON mm.mentee_id = u.user_id
                        WHERE mm.mentor_id = ? AND mm.status = 'pending'
                        ORDER BY mm.match_date DESC";
$stmt = $db->prepare($pendingRequestsQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$pendingRequests = [];
$pendingResult = $stmt->get_result();
while ($row = $pendingResult->fetch_assoc()) {
    $pendingRequests[] = $row;
}

// Get active mentees
$activeRequestsQuery = "SELECT mm.*, u.user_id as mentee_id, u.firstName, u.lastName, u.email, u.profile_picture 
                       FROM MentorshipMatches mm
                       JOIN Users u ON mm.mentee_id = u.user_id
                       WHERE mm.mentor_id = ? AND mm.status = 'active'
                       ORDER BY mm.match_date DESC";
$stmt = $db->prepare($activeRequestsQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$activeMentees = [];
$activeResult = $stmt->get_result();
while ($row = $activeResult->fetch_assoc()) {
    $activeMentees[] = $row;
}

// Initialize error and success message variables
$errorMsg = '';
$successMsg = '';

// Handle form submissions for accepting/declining mentee requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['mentee_id']) && isset($_POST['match_id'])) {
        $action = $_POST['action'];
        $menteeId = $_POST['mentee_id'];
        $matchId = $_POST['match_id'];

        if ($action === 'accept') {
            // Update status to active
            $updateQuery = "UPDATE MentorshipMatches SET status = 'active' WHERE match_id = ? AND mentor_id = ? AND mentee_id = ?";
            $stmt = $db->prepare($updateQuery);
            $stmt->bind_param("iii", $matchId, $userId, $menteeId);

            if ($stmt->execute()) {
                $successMsg = "You have successfully accepted the mentorship request!";
                // Refresh the page to show updated requests
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=" . urlencode($successMsg));
                exit;
            } else {
                $errorMsg = "Failed to accept the request. Please try again.";
            }
        } elseif ($action === 'decline') {
            // Update status to declined
            $updateQuery = "UPDATE MentorshipMatches SET status = 'declined' WHERE match_id = ? AND mentor_id = ? AND mentee_id = ?";
            $stmt = $db->prepare($updateQuery);
            $stmt->bind_param("iii", $matchId, $userId, $menteeId);

            if ($stmt->execute()) {
                $successMsg = "You have declined the mentorship request.";
                // Refresh the page to show updated requests
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=" . urlencode($successMsg));
                exit;
            } else {
                $errorMsg = "Failed to decline the request. Please try again.";
            }
        }
    }

    // Handle mentor profile updates
    if (isset($_POST['update_profile'])) {
        $yearsExperience = isset($_POST['yearsExperience']) ? (int)$_POST['yearsExperience'] : 0;
        $mentorBio = isset($_POST['mentorBio']) ? trim($_POST['mentorBio']) : '';

        // Update mentor profile
        $updateQuery = "UPDATE Mentors SET years_of_experience = ?, bio = ? WHERE user_id = ?";
        $stmt = $db->prepare($updateQuery);
        $stmt->bind_param("isi", $yearsExperience, $mentorBio, $userId);

        if ($stmt->execute()) {
            $successMsg = "Your mentor profile has been updated successfully!";

            // Refresh mentor data
            $stmt = $db->prepare($mentorQuery);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $mentorResult = $stmt->get_result();
            $mentorData = $mentorResult->fetch_assoc();
        } else {
            $errorMsg = "Failed to update your profile. Please try again.";
        }
    }
}

// Check for success message from URL
if (isset($_GET['success'])) {
    $successMsg = urldecode($_GET['success']);
}

$pageTitle = "Mentor Dashboard - RTC";
$currentPage = "mentors"; // Set current page for menu highlighting

// Define a constant to prevent direct access to the mentor header file
define('RTC_ACCESS', true);

// Include the mentor-only header
require_once '../../includes/mentor_only_header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <style>
        /* Styling for the mentor dashboard */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .main-content {
            margin-top: 80px;
        }

        .sidebar {
            width: 250px;
            float: left;
            margin-right: 30px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .sidebar-nav li {
            margin: 0;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #505050;
            padding: 15px;
            border-bottom: 1px solid #f1f1f1;
            transition: all 0.3s ease;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background-color: #FFC107;
            color: #141E61;
            font-weight: bold;
        }

        .sidebar-nav .icon {
            margin-right: 10px;
            font-size: 1.2em;
        }

        .content {
            margin-left: 280px;
        }

        .section {
            display: none;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .section.active {
            display: block;
        }

        .section-title {
            color: #141E61;
            font-size: 1.8rem;
            margin-bottom: 15px;
            border-bottom: 3px solid #FFC107;
            padding-bottom: 10px;
            display: inline-block;
        }

        .section-description {
            color: #505050;
            margin-bottom: 25px;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            background-color: #f8f9fa;
            border-radius: 10px;
            color: #505050;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .request-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .request-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .request-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .request-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .request-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            border: 3px solid #FFC107;
        }

        .request-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .request-name {
            font-weight: bold;
            font-size: 1.1rem;
            color: #141E61;
        }

        .request-email {
            color: #505050;
            font-size: 0.9rem;
        }

        .request-date {
            color: #505050;
            margin: 10px 0;
            font-size: 0.9rem;
        }

        .request-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-accept {
            background-color: #4CAF50;
            color: white;
        }

        .btn-accept:hover {
            background-color: #3e8e41;
        }

        .btn-decline {
            background-color: #f8f9fa;
            color: #505050;
        }

        .btn-decline:hover {
            background-color: #e9ecef;
        }

        .btn-update {
            background-color: #FFC107;
            color: #141E61;
            padding: 10px 20px;
            font-size: 1rem;
        }

        .btn-update:hover {
            background-color: #141E61;
            color: white;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #141E61;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 1rem;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-actions {
            margin-top: 30px;
        }

        .resource-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .resource-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .resource-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .resource-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #141E61;
        }

        .resource-title {
            font-size: 1.2rem;
            color: #141E61;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .resource-description {
            color: #505050;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .resource-link {
            color: #3d6cb9;
            text-decoration: none;
            font-weight: 600;
        }

        .resource-link:hover {
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sidebar {
                float: none;
                width: 100%;
                margin-bottom: 20px;
            }

            .content {
                margin-left: 0;
            }

            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
            }

            .sidebar-nav li {
                flex: 1 0 auto;
            }
        }

        @media (max-width: 768px) {

            .request-grid,
            .resource-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container clearfix">
        <div class="main-content">
            <!-- Sidebar Navigation -->
            <div class="sidebar">
                <ul class="sidebar-nav">
                    <li><a href="#mentee-requests" class="active" data-section="mentee-requests-section"><span class="icon">👥</span> Mentee Requests</a></li>
                    <li><a href="#my-mentees" data-section="my-mentees-section"><span class="icon">🎓</span> My Mentees</a></li>
                    <li><a href="#my-profile" data-section="my-profile-section"><span class="icon">📋</span> My Profile</a></li>
                    <li><a href="#mentor-resources" data-section="mentor-resources-section"><span class="icon">📚</span> Mentor Resources</a></li>
                </ul>
            </div>

            <!-- Main Content Area -->
            <div class="content">
                <!-- Success/Error Messages -->
                <?php if (!empty($successMsg)): ?>
                    <div class="alert alert-success">
                        <?php echo $successMsg; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errorMsg)): ?>
                    <div class="alert alert-danger">
                        <?php echo $errorMsg; ?>
                    </div>
                <?php endif; ?>

                <!-- Mentee Requests Section -->
                <div id="mentee-requests-section" class="section active">
                    <h2 class="section-title">Pending Mentee Requests</h2>
                    <p class="section-description">Review and respond to student requests to become your mentee.</p>

                    <?php if (empty($pendingRequests)): ?>
                        <div class="empty-state">
                            <p>You don't have any pending mentee requests at this time.</p>
                        </div>
                    <?php else: ?>
                        <div class="request-grid">
                            <?php foreach ($pendingRequests as $request): ?>
                                <div class="request-card">
                                    <div class="request-header">
                                        <div class="request-avatar">
                                            <?php if (!empty($request['profile_picture']) && $request['profile_picture'] != 'default.jpg'): ?>
                                                <img src="/rtc/uploads/profiles/<?php echo $request['profile_picture']; ?>" alt="<?php echo $request['firstName'] . ' ' . $request['lastName']; ?>">
                                            <?php else: ?>
                                                <img src="/rtc/assets/img/default-profile.jpg" alt="Default Profile">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="request-name"><?php echo $request['firstName'] . ' ' . $request['lastName']; ?></div>
                                            <div class="request-email"><?php echo $request['email']; ?></div>
                                        </div>
                                    </div>
                                    <div class="request-date">Requested on: <?php echo date('F j, Y', strtotime($request['match_date'])); ?></div>
                                    <form method="POST" action="">
                                        <input type="hidden" name="match_id" value="<?php echo $request['match_id']; ?>">
                                        <input type="hidden" name="mentee_id" value="<?php echo $request['mentee_id']; ?>">
                                        <div class="request-actions">
                                            <button type="submit" name="action" value="accept" class="btn btn-accept">Accept</button>
                                            <button type="submit" name="action" value="decline" class="btn btn-decline">Decline</button>
                                        </div>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- My Mentees Section -->
                <div id="my-mentees-section" class="section">
                    <h2 class="section-title">My Mentees</h2>
                    <p class="section-description">View and manage your current mentees.</p>

                    <?php if (empty($activeMentees)): ?>
                        <div class="empty-state">
                            <p>You don't have any active mentees at this time.</p>
                        </div>
                    <?php else: ?>
                        <div class="request-grid">
                            <?php foreach ($activeMentees as $mentee): ?>
                                <div class="request-card">
                                    <div class="request-header">
                                        <div class="request-avatar">
                                            <?php if (!empty($mentee['profile_picture']) && $mentee['profile_picture'] != 'default.jpg'): ?>
                                                <img src="/rtc/uploads/profiles/<?php echo $mentee['profile_picture']; ?>" alt="<?php echo $mentee['firstName'] . ' ' . $mentee['lastName']; ?>">
                                            <?php else: ?>
                                                <img src="/rtc/assets/img/default-profile.jpg" alt="Default Profile">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="request-name"><?php echo $mentee['firstName'] . ' ' . $mentee['lastName']; ?></div>
                                            <div class="request-email"><?php echo $mentee['email']; ?></div>
                                        </div>
                                    </div>
                                    <div class="request-date">Mentee since: <?php echo date('F j, Y', strtotime($mentee['match_date'])); ?></div>
                                    <div class="request-actions">
                                        <a href="mailto:<?php echo $mentee['email']; ?>" class="btn btn-accept">Contact</a>
                                        <a href="#schedule-meeting" class="btn btn-decline">Schedule Meeting</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Profile Section -->
                <div id="my-profile-section" class="section">
                    <h2 class="section-title">My Mentor Profile</h2>
                    <p class="section-description">Update your mentor profile to help students find and connect with you.</p>

                    <form id="mentorProfileForm" method="POST" action="">
                        <input type="hidden" name="update_profile" value="1">

                        <div class="form-group">
                            <label for="yearsExperience" class="form-label">Years of Experience</label>
                            <input type="number" id="yearsExperience" name="yearsExperience" value="<?php echo $mentorData['years_of_experience']; ?>" class="form-control" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="mentorBio" class="form-label">Bio</label>
                            <textarea id="mentorBio" name="mentorBio" class="form-control" rows="6" required><?php echo $mentorData['bio']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="mentorshipStyle" class="form-label">Mentorship Style</label>
                            <textarea id="mentorshipStyle" name="mentorshipStyle" class="form-control" rows="4" placeholder="Describe your mentorship style and approach..."></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-update">Update Profile</button>
                        </div>
                    </form>
                </div>

                <!-- Resources Section -->
                <div id="mentor-resources-section" class="section">
                    <h2 class="section-title">Mentor Resources</h2>
                    <p class="section-description">Helpful resources to enhance your mentoring skills and support your mentees effectively.</p>

                    <div class="resource-grid">
                        <div class="resource-card">
                            <div class="resource-icon">📝</div>
                            <h3 class="resource-title">Mentorship Best Practices</h3>
                            <p class="resource-description">Learn effective techniques for mentoring and supporting your mentees through their technical journey.</p>
                            <a href="#" class="resource-link">View Resource</a>
                        </div>

                        <div class="resource-card">
                            <div class="resource-icon">🎯</div>
                            <h3 class="resource-title">Goal Setting Guide</h3>
                            <p class="resource-description">Help your mentees set SMART goals and track their progress effectively.</p>
                            <a href="#" class="resource-link">View Resource</a>
                        </div>

                        <div class="resource-card">
                            <div class="resource-icon">💬</div>
                            <h3 class="resource-title">Effective Communication</h3>
                            <p class="resource-description">Strategies for clear and supportive communication with your mentees.</p>
                            <a href="#" class="resource-link">View Resource</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab navigation for sidebar
            const navLinks = document.querySelectorAll('.sidebar-nav a');
            const sections = document.querySelectorAll('.section');

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all links and sections
                    navLinks.forEach(item => item.classList.remove('active'));
                    sections.forEach(section => section.classList.remove('active'));

                    // Add active class to clicked link
                    this.classList.add('active');

                    // Show corresponding section
                    const sectionId = this.getAttribute('data-section');
                    document.getElementById(sectionId).classList.add('active');
                });
            });
        });
    </script>
</body>

</html>
<?php require_once '../../includes/footer.php'; ?>