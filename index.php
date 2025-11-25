<?php
session_start();

// Check if we should show login modal from URL parameter
if (isset($_GET['showLogin']) && $_GET['showLogin'] == 'true' && !isset($_SESSION['user_name'])) {
    $_SESSION['active_form'] = 'login';
    
    // Remove the parameter from URL to avoid showing on refresh
    echo '<script>history.replaceState({}, "", "index.php");</script>';
}

require_once 'config.php';

$name = $_SESSION['user_name'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? '';

// Clear alerts after reading
$_SESSION['alerts'] = [];

// If user is logged in, ensure modal doesn't show
if ($name !== null) {
    unset($_SESSION['active_form']);
    $_SESSION['user_name'] = $name;
    $_SESSION['user_id'] = $user_id;
}

// REMOVED: The code that automatically sets active_form to 'login'
// This prevents the modal from showing automatically on page load

// Determine current page
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Handle redirect after login
if (isset($_SESSION['redirect_url']) && is_logged_in()) {
    $redirect_url = $_SESSION['redirect_url'];
    unset($_SESSION['redirect_url']);
    header('Location: ' . $redirect_url);
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    session_start();
    
    $_SESSION['alerts'][] = [
        'type' => 'success',
        'message' => 'You have been logged out successfully. Please login again.'
    ];
    
    // Redirect to home page with parameter to show login modal
    header('Location: index.php?showLogin=true');
    exit();
}

$page_title = "Community Connect";
require_once 'header.php';
?>

<main>
    <?php
    // Include the appropriate page content with auth check
    switch($current_page) {
        case 'news':
            include 'pages/news.php';
            break;
        case 'jobs':
            include 'pages/jobs.php';
            break;
        case 'about':
            include 'pages/about.php';
            break;
        case 'contact':
            include 'pages/contact.php';
            break;
        default:
            include 'pages/home.php';
            break;
    }
    ?>
</main>

<?php require_once 'footer.php'; ?>