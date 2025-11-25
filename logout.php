<?php
session_start();

// Destroy all session data
session_destroy();

// Start a new session for alerts (optional - only if you need alerts on homepage)
session_start();

// Set success message
$_SESSION['alerts'][] = [
    'type' => 'success',
    'message' => 'You have been logged out successfully.'
];

// Redirect to main page instead of login page
header('Location: index.php');
exit();
?>