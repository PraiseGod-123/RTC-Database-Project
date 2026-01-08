<?php
// includes/auth_check.php

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /rtc/pages/authentication/login.php");
    exit;
}
