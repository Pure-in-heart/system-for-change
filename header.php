<?php
// This file is included by other files, so session is already started
$user_name = $_SESSION['user_name'] ?? $_SESSION['name'] ?? null;
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Ensure backward compatibility
if (isset($_SESSION['name']) && !isset($_SESSION['user_name'])) {
    $_SESSION['user_name'] = $_SESSION['name'];
}
if (isset($_SESSION['role']) && !isset($_SESSION['user_role'])) {
    $_SESSION['user_role'] = $_SESSION['role'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Community Connect' ?></title>
    <link rel="stylesheet" href="style.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <header>
        <a href="index.php" class="logo">Community Connect</a>

        <nav>
            <a href="index.php?page=home" class="<?= $current_page == 'home' ? 'active' : '' ?>">Home</a>
            <a href="index.php?page=news" class="<?= $current_page == 'news' ? 'active' : '' ?>">News</a>
            <a href="index.php?page=jobs" class="<?= $current_page == 'jobs' ? 'active' : '' ?>">Jobs</a>
            <a href="index.php?page=about" class="<?= $current_page == 'about' ? 'active' : '' ?>">About</a>
            <a href="index.php?page=contact" class="<?= $current_page == 'contact' ? 'active' : '' ?>">Contact</a>
        </nav>

        <div class="user-auth">
            <?php if (!empty($user_name)): ?>
            <div class="profile-box">
                <div class="avatar-circle"><?= strtoupper($user_name[0]); ?></div>
                <div class="dropdown">
                    <span>Welcome, <?= htmlspecialchars($user_name) ?></span>
                    <small class="role-badge role-<?= $_SESSION['user_role'] ?? 'user' ?>"><?= ucfirst($_SESSION['user_role'] ?? 'user') ?></small>
                    
                    <?php if (!is_profile_completed() && !is_admin()): ?>
                    <a href="profile_setup.php" style="color: #ef4444; font-weight: 600;">Complete Profile</a>
                    <?php endif; ?>
                    
                    <a href="profile.php">My Profile</a>
                    
                    <?php if (is_admin()): ?>
                    <a href="admin/admin-dashboard.php">Admin Dashboard</a>
                    <?php elseif (is_employer()): ?>
                    <a href="employer/employer-dashboard.php">Employer Dashboard</a>
                    <a href="employer/post_job.php">Post New Job</a>
                    <?php elseif (is_jobseeker()): ?>
                    <a href="jobseeker/jobseeker-dashboard.php">Job Seeker Dashboard</a>
                    <a href="jobseeker/browse_jobs.php">Browse Jobs</a>
                    <?php endif; ?>
                    
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            <?php else: ?>
            <a href="#" class="login-btn-modal">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <?php if (isset($_SESSION['redirect_to_profile']) && $_SESSION['redirect_to_profile']): ?>
        <script>
            setTimeout(() => {
                window.location.href = 'profile_setup.php';
            }, 1000);
        </script>
        <?php unset($_SESSION['redirect_to_profile']); ?>
    <?php endif; ?>