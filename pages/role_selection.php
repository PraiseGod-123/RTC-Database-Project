<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
$pageTitle = "Select Your Role - RTC";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit;
}

// Get database connection
require_once '../config/database.php';
$db = getDBConnection();

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $userId = $_SESSION['user_id'];
        $userRole = $_POST['user_role'];

        // Update user's role in database
        $updateQuery = "UPDATE Users SET user_role = ? WHERE user_id = ?";
        $stmt = $db->prepare($updateQuery);

        // Check if statement was prepared successfully
        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . $db->error);
        }

        $stmt->bind_param("si", $userRole, $userId);

        if ($stmt->execute()) {
            // Create record in corresponding role table
            if ($userRole === 'Mentor') {
                // Check if already in Mentors table
                $checkQuery = "SELECT COUNT(*) as count FROM Mentors WHERE user_id = ?";
                $checkStmt = $db->prepare($checkQuery);
                $checkStmt->bind_param("i", $userId);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                $count = $checkResult->fetch_assoc()['count'];

                if ($count == 0) {
                    // Insert into Mentors table
                    $mentorQuery = "INSERT INTO Mentors (user_id, years_of_experience, bio) VALUES (?, 0, '')";
                    $mentorStmt = $db->prepare($mentorQuery);
                    $mentorStmt->bind_param("i", $userId);
                    $mentorStmt->execute();
                }

                // Redirect to mentors page for mentors
                header("Location: mentors.php");
                exit;
            } else {
                // Check if already in Mentees table
                $checkQuery = "SELECT COUNT(*) as count FROM Mentees WHERE user_id = ?";
                $checkStmt = $db->prepare($checkQuery);
                $checkStmt->bind_param("i", $userId);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                $count = $checkResult->fetch_assoc()['count'];

                if ($count == 0) {
                    // Insert into Mentees table
                    $menteeQuery = "INSERT INTO Mentees (user_id, learning_goal) VALUES (?, '')";
                    $menteeStmt = $db->prepare($menteeQuery);
                    $menteeStmt->bind_param("i", $userId);
                    $menteeStmt->execute();
                }

                // Redirect to mentorship page for mentees
                header("Location: mentorship.php?newuser=true");
                exit;
            }
        } else {
            throw new Exception("Database update failed: " . $stmt->error);
        }
    } catch (Exception $e) {
        $error = "An error occurred: " . $e->getMessage();
        error_log($error);
    }
}
?>


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <style>
        :root {
            --navy-blue: #0a2463;
            --dark-blue: #1e3d59;
            --blue: #3d6cb9;
            --yellow: #ffc107;
            --light-yellow: #fff7d6;
            --white: #ffffff;
            --gray: #f5f5f5;
            --light-gray: #f8f9fa;
            --text-gray: #505050;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Mulish', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            font-family: 'Mulish', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .role-selection-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .role-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        .role-card {
            background-color: var(--white);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 2px solid transparent;
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .role-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .role-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .role-content h3 {
            font-size: 1.5rem;
            color: var(--navy-blue);
            margin-bottom: 1rem;
            text-align: center;
        }

        .role-content p {
            color: var(--text-gray);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .role-content ul {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }

        .role-content ul li {
            margin-bottom: 0.5rem;
            color: var(--text-gray);
        }

        .role-content input[type="radio"] {
            display: none;
        }

        .role-select {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background-color: var(--yellow);
            color: var(--navy-blue);
            font-weight: 700;
            border-radius: 50px;
            text-align: center;
            cursor: pointer;
            margin-top: auto;
            transition: all 0.3s ease;
            width: 100%;
        }

        .role-select:hover {
            background-color: var(--navy-blue);
            color: var(--white);
        }

        .role-select.selected {
            background-color: var(--navy-blue);
            color: var(--white);
        }

        .role-card.selected {
            border-color: var(--navy-blue);
        }

        .role-submit {
            text-align: center;
            margin-top: 3rem;
        }

        .submit-btn {
            padding: 1rem 3rem;
            background-color: var(--navy-blue);
            color: var(--white);
            font-weight: 700;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background-color: var(--yellow);
            color: var(--navy-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .error-container {
            background-color: #ffebee;
            color: #f44336;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .role-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="role-selection-container">
        <form method="POST" action="">
            <?php if (isset($error)): ?>
                <div class="error-container">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="role-grid">
                <div class="role-card" id="mentee-card" onclick="selectRole('mentee')">
                    <div class="role-icon">👩‍🎓</div>
                    <div class="role-content">
                        <h3>I'm a Student</h3>
                        <p>Join as a mentee to find guidance, learn new skills, and advance your career in tech.</p>
                        <ul>
                            <li>Connect with experienced mentors</li>
                            <li>Receive personalized guidance</li>
                            <li>Develop new technical skills</li>
                            <li>Get career advice and support</li>
                        </ul>
                        <input type="radio" id="role-mentee" name="user_role" value="Mentee" required>
                        <label for="role-mentee" class="role-select" id="mentee-label">Select Student Role</label>
                    </div>
                </div>

                <div class="role-card" id="mentor-card" onclick="selectRole('mentor')">
                    <div class="role-icon">👩‍🏫</div>
                    <div class="role-content">
                        <h3>I'm a Mentor</h3>
                        <p>Join as a mentor to share your knowledge, guide others, and give back to the community.</p>
                        <ul>
                            <li>Guide aspiring professionals</li>
                            <li>Share your expertise and experience</li>
                            <li>Build your leadership skills</li>
                            <li>Make a meaningful impact</li>
                        </ul>
                        <input type="radio" id="role-mentor" name="user_role" value="Mentor" required>
                        <label for="role-mentor" class="role-select" id="mentor-label">Select Mentor Role</label>
                    </div>
                </div>
            </div>

            <div class="role-submit">
                <button type="submit" class="submit-btn">Continue</button>
            </div>
        </form>
    </div>

    <script>
        // Script to handle card selection and button color change
        function selectRole(role) {
            const menteeCard = document.getElementById('mentee-card');
            const mentorCard = document.getElementById('mentor-card');
            const menteeRadio = document.getElementById('role-mentee');
            const mentorRadio = document.getElementById('role-mentor');
            const menteeLabel = document.getElementById('mentee-label');
            const mentorLabel = document.getElementById('mentor-label');

            if (role === 'mentee') {
                // Select mentee
                menteeRadio.checked = true;

                // Change mentee button to blue
                menteeLabel.classList.add('selected');
                menteeCard.classList.add('selected');

                // Reset mentor styling
                mentorLabel.classList.remove('selected');
                mentorCard.classList.remove('selected');
            } else {
                // Select mentor
                mentorRadio.checked = true;

                // Change mentor button to blue
                mentorLabel.classList.add('selected');
                mentorCard.classList.add('selected');

                // Reset mentee styling
                menteeLabel.classList.remove('selected');
                menteeCard.classList.remove('selected');
            }
        }

        // Initialize the page - ensure nothing is selected by default
        document.addEventListener('DOMContentLoaded', function() {
            // Optional: You can pre-select one option by uncommenting the next line
            // selectRole('mentee');
        });
    </script>
</body>

</html>