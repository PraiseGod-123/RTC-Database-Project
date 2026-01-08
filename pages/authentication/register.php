<?php
session_start();
$pageTitle = "Register - RTC";

// Include database connection
require_once __DIR__ . '/../../config/database.php';
$conn = getDBConnection();

// Initialize variables
$firstName = $lastName = $email = $password = $confirmPassword = "";
$errors = [];

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $firstName = htmlspecialchars(trim($_POST['firstName'] ?? ''));
    $lastName = htmlspecialchars(trim($_POST['lastName'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirmPassword'] ?? '');

    // Basic validation - just check if fields are not empty
    if (empty($firstName)) {
        $errors[] = "First name is required";
    }

    if (empty($lastName)) {
        $errors[] = "Last name is required";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords don't match";
    }

    // If no errors, register the user
    if (empty($errors)) {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user data
        $stmt = $conn->prepare("INSERT INTO Users (firstName, lastName, email, password, user_role, career_level) VALUES (?, ?, ?, ?, 'Mentee', 'undergraduate')");
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);

        if ($stmt->execute()) {
            // Get the new user ID
            $userId = $conn->insert_id;

            // Set session variables
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_firstname'] = $firstName;
            $_SESSION['user_email'] = $email;
            $_SESSION['is_new_user'] = true;

            // Redirect to role selection page
            header("Location: ../role_selection.php");
            exit;
        } else {
            $errors[] = "Registration failed. Please try again. Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/rtc/assets/css/signup_login.css">
</head>

<body>
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form id="signupForm" method="POST" action="">
                <h1>Create Account</h1>

                <?php if (!empty($errors)): ?>
                    <div class="error-container">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <input type="text" name="firstName" placeholder="First Name" value="<?php echo $firstName; ?>" required>
                <input type="text" name="lastName" placeholder="Last Name" value="<?php echo $lastName; ?>" required>
                <input type="email" name="email" placeholder="Email" value="<?php echo $email; ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
                <button type="submit" name="signup">Sign Up</button>
            </form>
        </div>

        <div class="form-container log-in">
            <form id="loginForm" method="POST" action="login.php">
                <h1>Sign In</h1>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <a href="#">Forgot Your Password?</a>
                <button type="submit">Sign In</button>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all site features</p>
                    <button class="hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p>Register with your personal details to use all site features</p>
                    <button class="hidden" id="register">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .error-container {
            background-color: #ffebee;
            color: #f44336;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            width: 100%;
        }

        .error-container ul {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }

        .success-message {
            background-color: #e8f5e9;
            color: #4caf50;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            width: 100%;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log("Signup/Login script loaded");

            // Get DOM elements
            const container = document.getElementById('container');
            const registerBtn = document.getElementById('register');
            const loginBtn = document.getElementById('login');
            const signupForm = document.getElementById('signupForm');
            const loginForm = document.getElementById('loginForm');

            // Toggle between login and signup forms
            if (registerBtn) {
                registerBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log("Register button clicked");
                    if (container) {
                        container.classList.add("active");
                    }
                });
            } else {
                console.log("Register button not found");
            }

            if (loginBtn) {
                loginBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log("Login button clicked");
                    if (container) {
                        container.classList.remove("active");
                    }
                });
            } else {
                console.log("Login button not found");
            }

            // Handle signup form submission
            if (signupForm) {
                signupForm.addEventListener('submit', function(e) {
                    console.log("Signup form submission attempted");

                    // Get form values
                    const firstName = signupForm.querySelector('input[name="firstName"]').value.trim();
                    const lastName = signupForm.querySelector('input[name="lastName"]').value.trim();
                    const email = signupForm.querySelector('input[name="email"]').value.trim();
                    const password = signupForm.querySelector('input[name="password"]').value;
                    const confirmPassword = signupForm.querySelector('input[name="confirmPassword"]').value;

                    // Basic validation
                    if (!firstName || !lastName || !email) {
                        e.preventDefault();
                        alert("Please fill in all required fields");
                        return false;
                    }

                    if (password !== confirmPassword) {
                        e.preventDefault();
                        alert("Passwords don't match");
                        return false;
                    }

                    // If validation passes, the form will submit
                    console.log("Signup validation passed, submitting form");
                    return true;
                });
            } else {
                console.log("Signup form not found");
            }

            // Additional debugging logs
            console.log("Script initialization complete");
        });
    </script>
</body>

</html>