<?php
session_start();
$pageTitle = "Login - RTC";

// Include database connection
require_once __DIR__ . '/../../config/database.php';
$conn = getDBConnection();

// Initialize variables
$email = $password = "";
$errors = [];

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../home.php");
    exit;
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($email)) {
        $errors[] = "Email is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    // If no errors, attempt login
    if (empty($errors)) {
        // Fetch user data
        $stmt = $conn->prepare("SELECT user_id, firstName, lastName, email, password, user_role FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_firstname'] = $user['firstName'];
                $_SESSION['user_email'] = $user['email'];

                // Update last login time
                $updateStmt = $conn->prepare("UPDATE Users SET last_login = NOW() WHERE user_id = ?");
                $updateStmt->bind_param("i", $user['user_id']);
                $updateStmt->execute();

                // Check if user has selected a role
                if (empty($user['user_role']) || $user['user_role'] == 'NULL') {
                    $_SESSION['is_new_user'] = true;
                    header("Location: ../role_selection.php");
                    exit;
                } else {
                    // Redirect to home page
                    header("Location: ../home.php");
                    exit;
                }
            } else {
                $errors[] = "Invalid email or password";
            }
        } else {
            $errors[] = "Invalid email or password";
        }
    }
}

// Check for redirect with message
$redirectMessage = '';
if (isset($_GET['message'])) {
    $redirectMessage = htmlspecialchars($_GET['message']);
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
    <div class="container" id="container" <?php echo isset($_GET['action']) && $_GET['action'] === 'register' ? 'class="active"' : ''; ?>>
        <div class="form-container sign-up">
            <form id="signupForm" method="POST" action="register.php">
                <h1>Create Account</h1>
                <input type="text" name="firstName" placeholder="First Name" required>
                <input type="text" name="lastName" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
                <button type="submit" name="signup">Sign Up</button>
            </form>
        </div>

        <div class="form-container log-in">
            <form id="loginForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <h1>Sign In</h1>

                <?php if (!empty($errors)): ?>
                    <div class="error-container">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($redirectMessage)): ?>
                    <div class="success-message">
                        <?php echo $redirectMessage; ?>
                    </div>
                <?php endif; ?>

                <input type="email" name="email" placeholder="Email" value="<?php echo $email; ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <a href="#">Forgot Your Password?</a>
                <button type="submit" name="login">Sign In</button>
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

            // Handle login form submission
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    console.log("Login form submission attempted");

                    // Get form values
                    const email = loginForm.querySelector('input[name="email"]').value.trim();
                    const password = loginForm.querySelector('input[name="password"]').value.trim();

                    // Basic validation
                    if (!email || !password) {
                        e.preventDefault();
                        alert("Please enter both email and password");
                        return false;
                    }

                    // If validation passes, the form will submit
                    console.log("Login validation passed, submitting form");
                    return true;
                });
            } else {
                console.log("Login form not found");
            }

            // Additional debugging logs
            console.log("Script initialization complete");
        });
    </script>
</body>

</html>