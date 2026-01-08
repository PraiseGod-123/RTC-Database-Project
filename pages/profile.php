<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection and functions
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit;
}

// Get user data
$userId = $_SESSION['user_id'];
$conn = getDBConnection();

// Get user information
$userQuery = "SELECT * FROM Users WHERE user_id = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
$stmt->close();

// Get user skills
$skillsQuery = "SELECT s.skill_id, s.skill_name, us.skill_level 
                FROM UserSkills us
                JOIN Skills s ON us.skill_id = s.skill_id
                WHERE us.user_id = ?";
$stmt = $conn->prepare($skillsQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$userSkills = [];
while ($skill = $result->fetch_assoc()) {
    $userSkills[] = $skill;
}
$stmt->close();

// Get user's mentor or mentees
$isMentor = ($userData['user_role'] === 'Mentor');

if ($isMentor) {
    // Get mentees
    $relationshipsQuery = "SELECT u.user_id, u.firstName, u.lastName, u.email, u.profile_picture, mm.match_date
                          FROM MentorshipMatches mm
                          JOIN Users u ON mm.mentee_id = u.user_id
                          WHERE mm.mentor_id = ? AND mm.status = 'active'";
    $relationshipType = 'mentees';
} else {
    // Get mentor
    $relationshipsQuery = "SELECT u.user_id, u.firstName, u.lastName, u.email, u.profile_picture, mm.match_date
                          FROM MentorshipMatches mm
                          JOIN Users u ON mm.mentor_id = u.user_id
                          WHERE mm.mentee_id = ? AND mm.status = 'active'";
    $relationshipType = 'mentor';
}

$stmt = $conn->prepare($relationshipsQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$relationships = [];
while ($relationship = $result->fetch_assoc()) {
    $relationships[] = $relationship;
}
$stmt->close();

// If no mentors/mentees in database, use sample static data for display
if (empty($relationships) && !$isMentor) {
    // Sample mentor data
    $relationships[] = [
        'user_id' => 1,
        'firstName' => 'Sarah',
        'lastName' => 'Johnson',
        'email' => 'sarah.johnson@example.com',
        'profile_picture' => '/api/placeholder/150/150',
        'match_date' => date('Y-m-d')
    ];
}

// Handle profile updates
$successMessage = '';
$errorMessage = '';
$activeTab = 'personal-info'; // Default active tab

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle different form submissions based on the action
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_personal':
                // Update personal information
                $firstName = trim($_POST['firstName']);
                $lastName = trim($_POST['lastName']);
                $email = trim($_POST['email']);
                $phone = trim($_POST['phone'] ?? '');
                $bio = trim($_POST['bio']);
                $activeTab = 'personal-info'; // Keep on personal info tab

                $updateQuery = "UPDATE Users SET firstName = ?, lastName = ?, email = ?, phone = ?, bio = ? WHERE user_id = ?";
                $stmt = $conn->prepare($updateQuery);
                $stmt->bind_param("sssssi", $firstName, $lastName, $email, $phone, $bio, $userId);

                if ($stmt->execute()) {
                    $successMessage = 'Personal information updated successfully!';
                    // Update session data
                    $_SESSION['user_firstname'] = $firstName;

                    // Update local user data
                    $userData['firstName'] = $firstName;
                    $userData['lastName'] = $lastName;
                    $userData['email'] = $email;
                    $userData['phone'] = $phone;
                    $userData['bio'] = $bio;
                } else {
                    $errorMessage = 'Failed to update personal information: ' . $stmt->error;
                }
                break;

            case 'update_password':
                // Update password
                $currentPassword = $_POST['currentPassword'];
                $newPassword = $_POST['newPassword'];
                $confirmPassword = $_POST['confirmPassword'];
                $activeTab = 'security'; // Keep on security tab

                // Verify current password
                $passwordQuery = "SELECT password FROM Users WHERE user_id = ?";
                $stmt = $conn->prepare($passwordQuery);
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                $passwordData = $result->fetch_assoc();

                if (!password_verify($currentPassword, $passwordData['password'])) {
                    $errorMessage = 'Current password is incorrect';
                } else if ($newPassword !== $confirmPassword) {
                    $errorMessage = 'New passwords do not match';
                } else {
                    // Hash the new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Update password
                    $updateQuery = "UPDATE Users SET password = ? WHERE user_id = ?";
                    $stmt = $conn->prepare($updateQuery);
                    $stmt->bind_param("si", $hashedPassword, $userId);

                    if ($stmt->execute()) {
                        $successMessage = 'Password updated successfully!';
                    } else {
                        $errorMessage = 'Failed to update password: ' . $stmt->error;
                    }
                }
                break;

            case 'add_skill':
                // Add new skill
                $skillName = trim($_POST['skillName']);
                $skillLevel = $_POST['skillLevel'];
                $activeTab = 'skills'; // Keep on skills tab

                // Check if skill exists
                $skillQuery = "SELECT skill_id FROM Skills WHERE skill_name = ?";
                $stmt = $conn->prepare($skillQuery);
                $stmt->bind_param("s", $skillName);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // Skill exists, get ID
                    $skillData = $result->fetch_assoc();
                    $skillId = $skillData['skill_id'];
                } else {
                    // Create new skill
                    $insertSkillQuery = "INSERT INTO Skills (skill_name) VALUES (?)";
                    $stmt = $conn->prepare($insertSkillQuery);
                    $stmt->bind_param("s", $skillName);
                    $stmt->execute();
                    $skillId = $stmt->insert_id;
                }

                // Check if user already has this skill
                $checkQuery = "SELECT 1 FROM UserSkills WHERE user_id = ? AND skill_id = ?";
                $stmt = $conn->prepare($checkQuery);
                $stmt->bind_param("ii", $userId, $skillId);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // Update existing skill
                    $updateSkillQuery = "UPDATE UserSkills SET skill_level = ? WHERE user_id = ? AND skill_id = ?";
                    $stmt = $conn->prepare($updateSkillQuery);
                    $stmt->bind_param("sii", $skillLevel, $userId, $skillId);

                    if ($stmt->execute()) {
                        $successMessage = 'Skill updated successfully!';
                    } else {
                        $errorMessage = 'Failed to update skill: ' . $stmt->error;
                    }
                } else {
                    // Add new skill for user
                    $addSkillQuery = "INSERT INTO UserSkills (user_id, skill_id, skill_level) VALUES (?, ?, ?)";
                    $stmt = $conn->prepare($addSkillQuery);
                    $stmt->bind_param("iis", $userId, $skillId, $skillLevel);

                    if ($stmt->execute()) {
                        $successMessage = 'Skill added successfully!';

                        // Add to local skills array
                        $userSkills[] = [
                            'skill_id' => $skillId,
                            'skill_name' => $skillName,
                            'skill_level' => $skillLevel
                        ];
                    } else {
                        $errorMessage = 'Failed to add skill: ' . $stmt->error;
                    }
                }
                break;

            case 'remove_skill':
                // Remove skill
                $skillId = $_POST['skill_id'];
                $activeTab = 'skills'; // Keep on skills tab

                $deleteQuery = "DELETE FROM UserSkills WHERE user_id = ? AND skill_id = ?";
                $stmt = $conn->prepare($deleteQuery);
                $stmt->bind_param("ii", $userId, $skillId);

                if ($stmt->execute()) {
                    $successMessage = 'Skill removed successfully!';

                    // Remove from local skills array
                    foreach ($userSkills as $key => $skill) {
                        if ($skill['skill_id'] == $skillId) {
                            unset($userSkills[$key]);
                            break;
                        }
                    }
                } else {
                    $errorMessage = 'Failed to remove skill: ' . $stmt->error;
                }
                break;
        }
    }

    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        // Define upload directory path - using an absolute path to ensure it works
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/rtc/uploads/profiles/';

        // Make sure the directory exists with proper permissions
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate unique filename
        $fileName = $userId . '_' . time() . '_' . basename($_FILES['profile_image']['name']);
        $uploadFile = $uploadDir . $fileName;

        // Validate file type
        $validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = $_FILES['profile_image']['type'];

        if (!in_array($fileType, $validTypes)) {
            $errorMessage = 'Invalid file type. Please upload a JPEG, PNG, or GIF image.';
        } else if ($_FILES['profile_image']['size'] > 5000000) { // 5MB limit
            $errorMessage = 'File is too large. Maximum size is 5MB.';
        } else {
            // Try to upload the file
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadFile)) {
                // Update database with new image path
                $imagePath = $fileName;
                $updateQuery = "UPDATE Users SET profile_picture = ? WHERE user_id = ?";
                $stmt = $conn->prepare($updateQuery);
                $stmt->bind_param("si", $imagePath, $userId);

                if ($stmt->execute()) {
                    $successMessage = 'Profile picture updated successfully!';
                    $userData['profile_picture'] = $imagePath;
                } else {
                    $errorMessage = 'Failed to update profile picture in database: ' . $conn->error;
                }
            } else {
                // Get error information
                $phpFileUploadErrors = [
                    0 => 'There is no error, the file uploaded with success',
                    1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
                    2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
                    3 => 'The uploaded file was only partially uploaded',
                    4 => 'No file was uploaded',
                    6 => 'Missing a temporary folder',
                    7 => 'Failed to write file to disk',
                    8 => 'A PHP extension stopped the file upload',
                ];
                $errorCode = $_FILES['profile_image']['error'];
                $errorMessage = 'Failed to upload image: ' . ($errorCode ? $phpFileUploadErrors[$errorCode] : 'Unknown error');

                // For debugging
                error_log("Upload failed. Error code: $errorCode. Path attempted: $uploadFile");
            }
        }
    }
}

// Set profile picture URL
$profilePicUrl = '/rtc/assets/img/default-profile.jpg';
if (!empty($userData['profile_picture'])) {
    if (
        strpos($userData['profile_picture'], '/api/') !== false ||
        strpos($userData['profile_picture'], 'http') === 0
    ) {
        $profilePicUrl = $userData['profile_picture']; // For placeholder or external images
    } else {
        $profilePicUrl = '/rtc/uploads/profiles/' . $userData['profile_picture'];
    }
}
$pageTitle = "My Profile - RTC";
$currentPage = "profile";
$additionalCSS = ["profile.css"];
$additionalJS = ["profile.js", "header-auth.js"];

include_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="bg-shapes">
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>
    </div>

    <div class="page-hero-container">
        <h1 class="page-title">My <span>Profile</span></h1>
        <p class="page-description">Manage your profile information, update your skills, and view your connections.</p>
    </div>

    <svg class="hero-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" fill="#ffffff">
        <path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z"></path>
    </svg>
</section>

<div class="profile-section">
    <div class="section-container">
        <!-- Success/Error Messages -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success">
                <?php echo $successMessage; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger">
                <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>

        <div class="profile-navigation">
            <div class="nav-item <?php echo ($activeTab == 'personal-info') ? 'active' : ''; ?>" data-tab="personal-info">
                <i class="fas fa-user">👤</i>
                <span>Personal Information</span>
            </div>
            <div class="nav-item <?php echo ($activeTab == 'skills') ? 'active' : ''; ?>" data-tab="skills">
                <i class="fas fa-code">🧠</i>
                <span>Skills & Expertise</span>
            </div>
            <div class="nav-item <?php echo ($activeTab == 'connections') ? 'active' : ''; ?>" data-tab="connections">
                <i class="fas fa-users">👥</i>
                <span><?php echo $isMentor ? 'My Mentees' : 'My Mentor'; ?></span>
            </div>
            <div class="nav-item <?php echo ($activeTab == 'security') ? 'active' : ''; ?>" data-tab="security">
                <i class="fas fa-lock">🔒</i>
                <span>Security</span>
            </div>
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt">📊</i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="authentication/logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt">🚪</i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <div class="profile-content">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <img src="<?php echo $profilePicUrl; ?>" alt="<?php echo $userData['firstName'] . ' ' . $userData['lastName']; ?>" id="profilePicture">
                    <div class="avatar-overlay">
                        <i class="fas fa-camera">📷</i>
                        <form id="imageUploadForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
                            <input type="file" name="profile_image" id="profileImageInput" accept="image/*">
                        </form>
                    </div>
                </div>
                <div class="profile-info">
                    <h2 id="profileName"><?php echo $userData['firstName'] . ' ' . $userData['lastName']; ?></h2>
                    <p id="profileEmail"><?php echo $userData['email']; ?></p>
                    <div class="profile-meta">
                        <i class="fas fa-user-tag"></i>
                        <?php echo $userData['user_role']; ?>
                    </div>
                </div>
            </div>

            <!-- Personal Information Tab -->
            <div id="personal-info" class="profile-tab <?php echo ($activeTab == 'personal-info') ? 'active' : ''; ?>">
                <div class="profile-form-container">
                    <h3>Personal Information</h3>
                    <div class="edit-toggle">
                        <span>Edit</span>
                        <label class="switch">
                            <input type="checkbox" id="editToggle">
                            <span class="slider round"></span>
                        </label>
                    </div>

                    <form id="personalInfoForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <input type="hidden" name="action" value="update_personal">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" id="firstName" name="firstName" value="<?php echo $userData['firstName']; ?>" class="form-control" disabled required>
                            </div>

                            <div class="form-group">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" id="lastName" name="lastName" value="<?php echo $userData['lastName']; ?>" class="form-control" disabled required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" value="<?php echo $userData['email']; ?>" class="form-control" disabled required>
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo $userData['phone'] ?? ''; ?>" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea id="bio" name="bio" class="form-control" disabled><?php echo $userData['bio'] ?? ''; ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" id="savePersonalInfo" class="save-btn" disabled>Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Skills Tab -->
            <div id="skills" class="profile-tab <?php echo ($activeTab == 'skills') ? 'active' : ''; ?>">
                <h3>Skills & Expertise</h3>
                <p class="tab-description">Add your technical and soft skills to showcase your expertise to the RTC community.</p>

                <div class="skills-container">
                    <form id="addSkillForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <input type="hidden" name="action" value="add_skill">

                        <div class="skill-input-group">
                            <input type="text" id="newSkill" name="skillName" placeholder="Add a new skill" class="form-control" required>
                            <select id="skillLevel" name="skillLevel" class="form-control">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                                <option value="expert">Expert</option>
                            </select>
                            <button type="submit" id="addSkillBtn" class="add-skill-btn">Add Skill</button>
                        </div>
                    </form>

                    <div class="skills-list-container">
                        <h4>My Skills</h4>
                        <div class="skills-list" id="skillsList">
                            <?php if (empty($userSkills)): ?>
                                <p class="empty-state">You haven't added any skills yet. Add your first skill above.</p>
                            <?php else: ?>
                                <?php foreach ($userSkills as $skill): ?>
                                    <div class="skill-item" data-skill-name="<?php echo $skill['skill_name']; ?>" data-skill-id="<?php echo $skill['skill_id']; ?>">
                                        <div class="skill-info">
                                            <span class="skill-name"><?php echo $skill['skill_name']; ?></span>
                                            <span class="skill-level"><?php echo ucfirst($skill['skill_level']); ?></span>
                                        </div>
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display: inline;">
                                            <input type="hidden" name="action" value="remove_skill">
                                            <input type="hidden" name="skill_id" value="<?php echo $skill['skill_id']; ?>">
                                            <button type="submit" class="remove-skill-btn">✕</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Connections Tab -->
            <div id="connections" class="profile-tab <?php echo ($activeTab == 'connections') ? 'active' : ''; ?>">
                <h3>
                    <?php echo $isMentor ? 'My Mentees' : 'My Mentor'; ?>
                </h3>

                <div class="connections-container">
                    <?php if (empty($relationships)): ?>
                        <p class="empty-state">
                            <?php if ($isMentor): ?>
                                You don't have any mentees assigned to you yet.
                            <?php else: ?>
                                You don't have a mentor assigned yet. <a href="mentorship.php">Find a mentor</a>.
                            <?php endif; ?>
                        </p>
                    <?php else: ?>
                        <div class="connections-grid">
                            <?php foreach ($relationships as $person): ?>
                                <div class="connection-card">
                                    <div class="connection-avatar">
                                        <?php if (!empty($person['profile_picture']) && $person['profile_picture'] != 'default.jpg' && strpos($person['profile_picture'], '/api/') === false): ?>
                                            <img src="/rtc/uploads/profiles/<?php echo $person['profile_picture']; ?>" alt="<?php echo $person['firstName'] . ' ' . $person['lastName']; ?>">
                                        <?php elseif (strpos($person['profile_picture'], '/api/') !== false): ?>
                                            <img src="<?php echo $person['profile_picture']; ?>" alt="<?php echo $person['firstName'] . ' ' . $person['lastName']; ?>">
                                        <?php else: ?>
                                            <img src="/rtc/assets/img/default-profile.jpg" alt="Default Profile">
                                        <?php endif; ?>
                                    </div>
                                    <div class="connection-details">
                                        <h4 class="connection-name"><?php echo $person['firstName'] . ' ' . $person['lastName']; ?></h4>
                                        <p class="connection-email"><?php echo $person['email']; ?></p>
                                        <p class="connection-date">Connected since: <?php echo date('F j, Y', strtotime($person['match_date'])); ?></p>
                                    </div>
                                    <div class="connection-actions">
                                        <a href="mailto:<?php echo $person['email']; ?>" class="contact-btn">
                                            <i class="fas fa-envelope">📧</i> Contact
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Security Tab -->
            <div id="security" class="profile-tab <?php echo ($activeTab == 'security') ? 'active' : ''; ?>">
                <h3>Security & Password</h3>
                <p class="tab-description">Update your password and manage account security settings.</p>

                <div class="security-container">
                    <form id="passwordForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <input type="hidden" name="action" value="update_password">

                        <div class="form-group">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" id="currentPassword" name="currentPassword" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" id="newPassword" name="newPassword" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                        </div>

                        <div class="password-requirements">
                            <p>Password Requirements:</p>
                            <ul>
                                <li>At least 8 characters long</li>
                                <li>Contains at least one uppercase letter</li>
                                <li>Contains at least one number</li>
                                <li>Contains at least one special character</li>
                            </ul>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="save-btn">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal" id="successModal">
    <div class="modal-content">
        <div class="success-icon">✓</div>
        <h2>Success!</h2>
        <p id="successMessage">Your changes have been saved successfully.</p>
        <button id="closeSuccessBtn" class="btn-primary">Close</button>
    </div>
</div>
<style>
    /* Alert Messages */
    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        grid-column: span 2;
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

    /* Navigation Item with link */
    .nav-item .nav-link {
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* Animation for uploading */
    .uploading {
        position: relative;
        overflow: hidden;
    }

    .uploading::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        to {
            left: 100%;
        }
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        color: var(--text-gray);
        font-style: italic;
        padding: 2rem 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab navigation
        const navItems = document.querySelectorAll('.nav-item[data-tab]');
        const tabContents = document.querySelectorAll('.profile-tab');

        navItems.forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all tabs
                navItems.forEach(tab => tab.classList.remove('active'));
                tabContents.forEach(tab => tab.classList.remove('active'));

                // Add active class to clicked tab
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Edit toggle switch
        const editToggle = document.getElementById('editToggle');
        const formFields = document.querySelectorAll('#personalInfoForm input, #personalInfoForm textarea');
        const saveBtn = document.getElementById('savePersonalInfo');

        if (editToggle) {
            editToggle.addEventListener('change', function() {
                formFields.forEach(field => {
                    field.disabled = !this.checked;
                });
                saveBtn.disabled = !this.checked;
            });
        }
        // Profile image upload handling
        const profileImageInput = document.getElementById('profileImageInput');
        const profileAvatar = document.querySelector('.profile-avatar');

        if (profileImageInput && profileAvatar) {
            // When avatar is clicked, trigger file input
            profileAvatar.addEventListener('click', function(e) {
                if (!e.target.closest('input[type="file"]')) {
                    profileImageInput.click();
                }
            });

            // When file is selected, submit the form
            profileImageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    // Preview image before upload
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('profilePicture').src = e.target.result;
                        // Add uploading animation class
                        profileAvatar.classList.add('uploading');
                    };
                    reader.readAsDataURL(this.files[0]);

                    // Submit form to upload image
                    document.getElementById('imageUploadForm').submit();
                }
            });
        }

        // Success modal handling
        const successModal = document.getElementById('successModal');
        const closeSuccessBtn = document.getElementById('closeSuccessBtn');

        if (closeSuccessBtn && successModal) {
            closeSuccessBtn.addEventListener('click', function() {
                successModal.classList.remove('active');
            });
        }

        // If there's a success message, show modal
        const successMessage = "<?php echo addslashes($successMessage); ?>";
        if (successMessage && successModal) {
            document.getElementById('successMessage').textContent = successMessage;
            successModal.classList.add('active');
        }

        // Close modal when clicking outside
        if (successModal) {
            successModal.addEventListener('click', function(e) {
                if (e.target === successModal) {
                    successModal.classList.remove('active');
                }
            });
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && successModal && successModal.classList.contains('active')) {
                successModal.classList.remove('active');
            }
        });
    });
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>