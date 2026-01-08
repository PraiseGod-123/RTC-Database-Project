<?php
session_start();

// Include database connection
require_once __DIR__ . '/../config/database.php';
$conn = getDBConnection();

// Check if user is logged in
$userLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);

// Initialize variables for error and success messages
$errors = [];
$successMessage = "";

// Check for redirect from signup page
$isNewUser = isset($_GET['newuser']) && $_GET['newuser'] === 'true';

// Function to ensure mentor exists in database
function ensureMentorExists($conn, $mentorId)
{
    // First check if the user exists
    $userQuery = "SELECT user_id FROM Users WHERE user_id = ?";
    $stmt = $conn->prepare($userQuery);
    $stmt->bind_param("i", $mentorId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return false;
    }

    // Check if user is in Mentors table
    $mentorQuery = "SELECT user_id FROM Mentors WHERE user_id = ?";
    $stmt = $conn->prepare($mentorQuery);
    $stmt->bind_param("i", $mentorId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Insert into Mentors table if not exists
        $insertQuery = "INSERT INTO Mentors (user_id, years_of_experience, bio) VALUES (?, 5, 'Experienced mentor ready to help.')";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("i", $mentorId);
        return $stmt->execute();
    }

    return true;
}

// Process mentor selection form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mentor_id'])) {
    if (!$userLoggedIn) {
        // If not logged in, set JS alert message
        echo "<script>
            alert('Please log in or create an account to select a mentor');
            window.location.href = 'authentication/login.php?redirect=mentorship.php';
        </script>";
        exit;
    }

    $userId = $_SESSION['user_id'];
    $mentorId = (int)$_POST['mentor_id'];

    // Check if already has an active mentorship
    $checkQuery = "SELECT COUNT(*) as count FROM MentorshipMatches 
                  WHERE mentee_id = ? AND status = 'active'";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $checkResult = $stmt->get_result();
    $checkData = $checkResult->fetch_assoc();
    $hasActiveMentor = ($checkData['count'] > 0);

    if ($hasActiveMentor) {
        $errors[] = "You already have an active mentor. Please end your current mentorship before selecting a new mentor.";
    } else {
        try {
            // Make sure mentor exists first
            if (ensureMentorExists($conn, $mentorId)) {
                // Create new mentorship match
                $insertQuery = "INSERT INTO MentorshipMatches (mentor_id, mentee_id, match_date, status) 
                               VALUES (?, ?, CURDATE(), 'pending')";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("ii", $mentorId, $userId);

                if ($stmt->execute()) {
                    // Get mentor name for success message
                    $mentorQuery = "SELECT CONCAT(firstName, ' ', lastName) AS mentorName 
                                   FROM Users WHERE user_id = ?";
                    $mentorStmt = $conn->prepare($mentorQuery);
                    $mentorStmt->bind_param("i", $mentorId);
                    $mentorStmt->execute();
                    $mentorResult = $mentorStmt->get_result();
                    $mentorName = $mentorResult->fetch_assoc()['mentorName'] ?? 'your mentor';

                    // Set session success message
                    $_SESSION['success_message'] = "You've successfully sent a mentorship request to $mentorName! They will review your request soon.";

                    // Redirect to home page
                    header("Location: home.php");
                    exit;
                } else {
                    // Generic error message
                    $errors[] = "Failed to select mentor. Please try again later.";

                    // Log the actual error for debugging
                    error_log("Mentorship selection error: " . $stmt->error);
                }
            } else {
                $errors[] = "The selected mentor is not available. Please choose another mentor.";
            }
        } catch (Exception $e) {
            // Generic error message
            $errors[] = "An error occurred. Please try again later.";

            // Log the actual error for debugging
            error_log("Mentorship selection error: " . $e->getMessage());
        }
    }
}

// Get all available mentors from the database
$mentorsQuery = "SELECT u.user_id, u.firstName, u.lastName, u.profile_picture, u.email, 
                 m.years_of_experience, m.bio,
                 GROUP_CONCAT(s.skill_name SEPARATOR ', ') as skills
                 FROM Users u
                 JOIN Mentors m ON u.user_id = m.user_id
                 LEFT JOIN UserSkills us ON u.user_id = us.user_id
                 LEFT JOIN Skills s ON us.skill_id = s.skill_id
                 WHERE u.user_role = 'Mentor'
                 GROUP BY u.user_id
                 ORDER BY u.firstName, u.lastName";

$mentorsResult = $conn->query($mentorsQuery);
$mentors = [];

if ($mentorsResult && $mentorsResult->num_rows > 0) {
    while ($row = $mentorsResult->fetch_assoc()) {
        // Assign a field for display purposes
        // In a real app, you'd store this in your database
        $row['field'] = determineField($row['skills'] ?? '');
        $mentors[] = $row;
    }
}

// Fallback to static mentors if no mentors found in database
if (empty($mentors)) {
    $mentors = [
        [
            'user_id' => 1,
            'firstName' => 'Sarah',
            'lastName' => 'Johnson',
            'profile_picture' => '/api/placeholder/150/150',
            'years_of_experience' => 8,
            'bio' => 'Specialized in full-stack development with a focus on React and Node.js. Passionate about mentoring new developers and promoting best practices.',
            'skills' => 'JavaScript, React, Node.js, GraphQL, AWS',
            'field' => 'tech'
        ],
        [
            'user_id' => 2,
            'firstName' => 'Michael',
            'lastName' => 'Chen',
            'profile_picture' => '/api/placeholder/150/150',
            'years_of_experience' => 10,
            'bio' => 'Experienced design leader with expertise in user-centered design processes. Passionate about creating intuitive and accessible digital experiences.',
            'skills' => 'UI Design, UX Research, Figma, Adobe CC, Prototyping',
            'field' => 'design'
        ],
        // Include a few more fallback mentors here
    ];
}

// Helper function to determine the field based on skills
function determineField($skillsStr)
{
    $skills = strtolower($skillsStr);

    if (
        strpos($skills, 'react') !== false ||
        strpos($skills, 'javascript') !== false ||
        strpos($skills, 'python') !== false ||
        strpos($skills, 'java') !== false ||
        strpos($skills, 'node') !== false
    ) {
        return 'tech';
    }

    if (
        strpos($skills, 'design') !== false ||
        strpos($skills, 'ui') !== false ||
        strpos($skills, 'ux') !== false ||
        strpos($skills, 'figma') !== false
    ) {
        return 'design';
    }

    if (
        strpos($skills, 'data') !== false ||
        strpos($skills, 'analytics') !== false ||
        strpos($skills, 'sql') !== false ||
        strpos($skills, 'machine learning') !== false
    ) {
        return 'data';
    }

    if (
        strpos($skills, 'product') !== false ||
        strpos($skills, 'management') !== false ||
        strpos($skills, 'agile') !== false ||
        strpos($skills, 'scrum') !== false
    ) {
        return 'product';
    }

    // Default field if we can't determine
    return 'tech';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Mentor - RTC</title>
    <link rel="stylesheet" href="/rtc/assets/css/mentorship.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</head>

<body>
    <!-- Hero Section -->
    <section class="page-hero">
        <div class="bg-shapes">
            <div class="bg-shape shape-1"></div>
            <div class="bg-shape shape-2"></div>
            <div class="bg-shape shape-3"></div>
        </div>

        <div class="page-hero-container">
            <h1 class="page-title">Find Your <span>Mentor</span></h1>
            <p class="page-description">
                <?php if ($isNewUser): ?>
                    Welcome to RTC! As a new member, we encourage you to choose a mentor who can guide you on your tech journey. Browse through our mentors below, view their profiles, and select someone whose expertise aligns with your goals.
                <?php else: ?>
                    Connect with experienced professionals who can guide you on your tech journey. Our mentors are passionate about sharing their knowledge and helping you achieve your career goals.
                <?php endif; ?>
            </p>
        </div>

        <svg class="hero-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" fill="#ffffff">
            <path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z"></path>
        </svg>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="filter-container">
            <div class="filter-label">Filter by:</div>
            <div class="filter-group">
                <button class="filter-btn active" data-filter="all">All Fields</button>
                <button class="filter-btn" data-filter="tech">Tech Development</button>
                <button class="filter-btn" data-filter="design">Design</button>
                <button class="filter-btn" data-filter="data">Data Science</button>
                <button class="filter-btn" data-filter="product">Product Management</button>
            </div>
            <div class="search-container">
                <span class="search-icon">🔍</span>
                <input type="text" class="search-input" id="mentorSearch" placeholder="Search mentors...">
            </div>
        </div>
    </section>

    <!-- Mentors Section -->
    <section class="mentors-section">
        <div class="section-container">
            <!-- Success/Error Messages -->
            <?php if (!empty($successMessage)): ?>
                <div class="success-message"><?php echo $successMessage; ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="section-heading">
                <h2 class="section-title">Our Mentors</h2>
            </div>

            <div class="mentors-grid" id="mentorsGrid">
                <?php if (empty($mentors)): ?>
                    <p class="empty-state">There are currently no mentors available. Please check back later.</p>
                <?php else: ?>
                    <?php foreach ($mentors as $mentor): ?>
                        <div class="mentor-card" data-field="<?php echo $mentor['field']; ?>">
                            <div class="mentor-header">
                                <div class="field-badge <?php echo $mentor['field']; ?>"><?php echo ucfirst($mentor['field']); ?></div>
                                <img src="<?php echo !empty($mentor['profile_picture']) ? $mentor['profile_picture'] : '/api/placeholder/150/150'; ?>" alt="<?php echo $mentor['firstName'] . ' ' . $mentor['lastName']; ?>" class="mentor-avatar">
                                <h3 class="mentor-name"><?php echo $mentor['firstName'] . ' ' . $mentor['lastName']; ?></h3>
                                <p class="mentor-title">Tech Professional</p>
                            </div>
                            <div class="mentor-body">
                                <p class="mentor-description">
                                    <?php
                                    if (strlen($mentor['bio']) > 120) {
                                        echo substr($mentor['bio'], 0, 120) . '...';
                                    } else {
                                        echo $mentor['bio'];
                                    }
                                    ?>
                                </p>
                                <div class="mentor-skills">
                                    <?php
                                    $skillsArray = explode(', ', $mentor['skills']);
                                    $skillsToShow = array_slice($skillsArray, 0, 3);
                                    foreach ($skillsToShow as $skill):
                                    ?>
                                        <span class="skill-tag"><?php echo $skill; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="mentor-footer">
                                <div class="experience">
                                    <div class="experience-label">Experience</div>
                                    <div class="experience-years"><?php echo $mentor['years_of_experience']; ?> years</div>
                                </div>
                                <button class="select-btn" data-mentor-id="<?php echo $mentor['user_id']; ?>">View Profile</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Mentor Profile Modal -->
    <div class="mentor-modal" id="mentorModal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-close">&times;</div>
            <div class="modal-body">
                <div class="modal-profile">
                    <img src="" alt="Mentor" class="modal-avatar" id="modalAvatar">
                    <h2 class="modal-name" id="modalName"></h2>
                    <p class="modal-title" id="modalTitle"></p>
                    <div class="modal-badge" id="modalBadge"></div>

                    <div class="modal-stats">
                        <div class="stat-item">
                            <div class="stat-value" id="modalYears"></div>
                            <div class="stat-label">Years Experience</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" id="modalMentees"></div>
                            <div class="stat-label">Mentees</div>
                        </div>
                    </div>

                    <div class="modal-socials">
                        <a href="#" class="social-icon" id="modalLinkedin">in</a>
                        <a href="#" class="social-icon" id="modalTwitter">t</a>
                        <a href="#" class="social-icon" id="modalGithub">gh</a>
                    </div>
                </div>

                <div class="modal-info">
                    <div class="modal-info-section">
                        <h3 class="modal-section-title">About Me</h3>
                        <p class="modal-about" id="modalAbout"></p>
                    </div>

                    <div class="modal-info-section">
                        <h3 class="modal-section-title">Skills</h3>
                        <div class="modal-skills-grid" id="modalSkills">
                            <!-- Skills will be populated dynamically -->
                        </div>
                    </div>

                    <div class="modal-info-section">
                        <h3 class="modal-section-title">Experience</h3>
                        <div id="modalExperience">
                            <!-- Experience will be populated dynamically -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-actions">
                <h3 class="modal-action-title">Ready to Connect?</h3>
                <p class="action-text">If you think this mentor is a good match for your goals, click the button below to request them as your mentor. They'll review your request and reach out to schedule your first session if accepted.</p>
                <form method="POST" action="">
                    <input type="hidden" name="mentor_id" id="selectedMentorId" value="">
                    <button type="submit" class="action-btn" id="selectMentorBtn">Request as My Mentor</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal <?php echo !empty($successMessage) ? 'active' : ''; ?>" id="successModal">
        <div class="success-content">
            <div class="success-icon">✓</div>
            <h2>Success!</h2>
            <?php if (!empty($successMessage)): ?>
                <p><?php echo $successMessage; ?></p>
                <p>You will be redirected to the home page in a few seconds...</p>
                <a href="home.php" class="btn-primary">Go to Home Page Now</a>
            <?php else: ?>
                <p>You have successfully selected <span id="selectedMentorName">your mentor</span> as your mentor.</p>
                <p>They will contact you shortly to schedule your first meeting.</p>
                <a href="home.php" class="btn-primary">Return to Home</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const filterTabs = document.querySelectorAll('.filter-btn');
            const mentorCards = document.querySelectorAll('.mentor-card');

            // Modal elements
            const mentorModal = document.getElementById('mentorModal');
            const modalOverlay = document.querySelector('.modal-overlay');
            const modalClose = document.querySelector('.modal-close');
            const detailsBtns = document.querySelectorAll('.select-btn');

            // Filter events when tabs are clicked
            if (filterTabs.length > 0) {
                filterTabs.forEach(tab => {
                    tab.addEventListener('click', function() {
                        // Remove active class from all buttons
                        filterTabs.forEach(b => b.classList.remove('active'));

                        // Add active class to clicked button
                        this.classList.add('active');

                        // Get filter value
                        const filterValue = this.getAttribute('data-filter');

                        // Show/hide mentors based on filter
                        mentorCards.forEach(card => {
                            if (filterValue === 'all' || card.getAttribute('data-field') === filterValue) {
                                card.style.display = 'flex';
                                // Add animation
                                card.classList.add('fade-in');
                                setTimeout(() => {
                                    card.classList.remove('fade-in');
                                }, 500);
                            } else {
                                card.style.display = 'none';
                            }
                        });
                    });
                });
            }

            // Search functionality
            const searchInput = document.getElementById('mentorSearch');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();

                    mentorCards.forEach(card => {
                        const mentorName = card.querySelector('.mentor-name').textContent.toLowerCase();
                        const mentorDescription = card.querySelector('.mentor-description').textContent.toLowerCase();
                        const mentorSkills = Array.from(card.querySelectorAll('.skill-tag')).map(skillTag => skillTag.textContent.toLowerCase());

                        // Check if mentor matches search
                        const matches = mentorName.includes(searchTerm) ||
                            mentorDescription.includes(searchTerm) ||
                            mentorSkills.some(skill => skill.includes(searchTerm));

                        if (matches) {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            }

            // Modal functionality
            function openModal(mentorId) {
                const mentorCard = document.querySelector(`.select-btn[data-mentor-id="${mentorId}"]`).closest('.mentor-card');
                const mentorName = mentorCard.querySelector('.mentor-name').textContent;
                const mentorTitle = mentorCard.querySelector('.mentor-title').textContent;
                const mentorAvatar = mentorCard.querySelector('.mentor-avatar').src;
                const mentorField = mentorCard.getAttribute('data-field');
                const mentorYears = mentorCard.querySelector('.experience-years').textContent.split(' ')[0];
                const mentorDescription = mentorCard.querySelector('.mentor-description').textContent;
                const mentorSkills = Array.from(mentorCard.querySelectorAll('.skill-tag')).map(skill => skill.textContent);

                // Set modal values
                document.getElementById('modalName').textContent = mentorName;
                document.getElementById('modalTitle').textContent = mentorTitle;
                document.getElementById('modalAvatar').src = mentorAvatar;
                document.getElementById('modalBadge').textContent = mentorField.charAt(0).toUpperCase() + mentorField.slice(1);
                document.getElementById('modalBadge').className = `modal-badge ${mentorField}`;
                document.getElementById('modalYears').textContent = mentorYears;
                document.getElementById('modalMentees').textContent = Math.floor(Math.random() * 10) + 5; // Random number for demo
                document.getElementById('modalAbout').textContent = mentorDescription;

                // Set mentor ID for form submission
                document.getElementById('selectedMentorId').value = mentorId;

                // Populate skills
                const skillsContainer = document.getElementById('modalSkills');
                skillsContainer.innerHTML = '';
                mentorSkills.forEach(skill => {
                    const skillEl = document.createElement('div');
                    skillEl.className = 'modal-skill';
                    skillEl.innerHTML = `
                        <div class="skill-icon">🔹</div>
                        <div class="skill-name">${skill}</div>
                    `;
                    skillsContainer.appendChild(skillEl);
                });

                // Populate experience (using placeholder data for demo)
                const expContainer = document.getElementById('modalExperience');
                expContainer.innerHTML = `
                    <div class="experience-item">
                        <div class="exp-header">
                            <div>
                                <div class="exp-position">${mentorTitle}</div>
                                <div class="exp-company">Current Position</div>
                            </div>
                            <div class="exp-time">Present</div>
                        </div>
                        <div class="exp-description">Working on cutting-edge technologies and mentoring junior developers.</div>
                    </div>
                    <div class="experience-item">
                        <div class="exp-header">
                            <div>
                                <div class="exp-position">Senior Developer</div>
                                <div class="exp-company">Previous Company</div>
                            </div>
                            <div class="exp-time">2020 - 2023</div>
                        </div>
                        <div class="exp-description">Led development teams and implemented best practices.</div>
                    </div>
                `;

                // Display modal
                mentorModal.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }

            // Close modal function
            function closeModal() {
                mentorModal.classList.remove('active');
                document.body.style.overflow = 'auto'; // Re-enable scrolling
            }

            // Add click event listeners to View Profile buttons
            detailsBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const mentorId = this.getAttribute('data-mentor-id');
                    openModal(mentorId);
                });
            });

            // Close modal when clicking close button
            if (modalClose) {
                modalClose.addEventListener('click', closeModal);
            }

            // Close modal when clicking overlay
            if (modalOverlay) {
                modalOverlay.addEventListener('click', closeModal);
            }

            // Close modal with ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mentorModal.classList.contains('active')) {
                    closeModal();
                }
            });

            // Success modal automatic closing
            const successModal = document.getElementById('successModal');
            if (successModal && successModal.classList.contains('active')) {
                // Auto-redirect after 3 seconds
                setTimeout(() => {
                    window.location.href = 'home.php';
                }, 3000);
            }
        });
    </script>
</body>

</html>