<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Get the current user's profile picture
function getUserProfileImage($userId)
{
    $defaultImage = '/rtc/assets/img/default-profile.jpg';

    if (!$userId) {
        return $defaultImage;
    }

    $conn = getDBConnection();

    // Get user profile picture from database
    $stmt = $conn->prepare("SELECT profile_picture FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!empty($row['profile_picture']) && $row['profile_picture'] != 'default.jpg') {
            return '/rtc/uploads/profiles/' . $row['profile_picture'];
        }
    }

    // Return default profile picture if none is set
    return $defaultImage;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="/rtc/assets/js/header-menu.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'RTC - Rewriting The Code'; ?></title>


    <!-- CSS Files -->
    <link rel="stylesheet" href="/rtc/assets/css/home.css">
    <?php if (isset($additionalCSS)) {
        foreach ($additionalCSS as $css) { ?>
            <link rel="stylesheet" href="/rtc/assets/css/<?php echo $css; ?>">
    <?php }
    } ?>

    <!--Hamburger fix -->
    <link rel="stylesheet" href="/rtc/assets/css/header-menu.css">
    <style>
        /* Critical hamburger menu fixes */
        @media (max-width: 768px) {
            .hamburger {
                display: block !important;
                cursor: pointer !important;
            }

            .menu {
                position: fixed !important;
                top: 0 !important;
                right: -100% !important;
                width: 70% !important;
                height: 100vh !important;
                background-color: #0a2463 !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 2rem !important;
                transition: all 0.4s ease !important;
                z-index: 990 !important;
            }

            .menu.active {
                right: 0 !important;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-content">
            <a href="/rtc/index.php" class="logo">RTC</a>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <nav class="menu">
                <a href="/rtc/index.php" class="menu-item <?php echo ($currentPage === 'home') ? 'active' : ''; ?>">Home</a>
                <a href="/rtc/index.php#about" class="menu-item <?php echo ($currentPage === 'about') ? 'active' : ''; ?>">About</a>
                <a href="/rtc/pages/events.php" class="menu-item <?php echo ($currentPage === 'events') ? 'active' : ''; ?>">Events</a>
                <a href="/rtc/pages/contact.php" class="menu-item <?php echo ($currentPage === 'contact') ? 'active' : ''; ?>">Contact</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/rtc/pages/mentorship.php" class="menu-item <?php echo ($currentPage === 'mentorship') ? 'active' : ''; ?>">Mentorship</a>
                <?php endif; ?>
            </nav>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/rtc/pages/profile.php" class="profile-link">
                    <img src="<?php echo getUserProfileImage($_SESSION['user_id']); ?>" alt="" class="profile-img">
                    <span>Hello <?php echo $_SESSION['user_firstname']; ?></span>
                </a>
            <?php else: ?>
                <a href="/rtc/pages/authentication/login.php" class="register-btn">Register</a>
            <?php endif; ?>
        </div>
    </header>
    <script src="/rtc/assets/js/header-menu.js"></script>

    <script>
        // Immediate hamburger menu fix
        document.addEventListener('DOMContentLoaded', function() {
            console.log("Immediate hamburger fix loading");

            // Clean slate approach - remove any existing event listeners
            const originalHamburger = document.querySelector('.hamburger');
            if (originalHamburger) {
                // Create a clone to remove all event listeners
                const newHamburger = originalHamburger.cloneNode(true);
                originalHamburger.parentNode.replaceChild(newHamburger, originalHamburger);

                // Add event listener to the new element
                newHamburger.addEventListener('click', function(e) {
                    console.log("Hamburger clicked - direct fix");
                    e.stopPropagation();
                    this.classList.toggle('active');
                    document.querySelector('.menu').classList.toggle('active');
                });
            } else {
                console.log("Hamburger element not found!");
            }
        });
    </script>

</body>