<?php
// Fix session warnings - put this at the VERY TOP
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 1800);
session_start();

// Include database configuration
require_once '../config.php';

// Check if user is logged in and has the correct role
if (!is_logged_in() || !has_role('jobseeker')) {
    header('Location: ../login.php');
    exit;
}

// Get user data using existing function
$user = get_user_by_email_and_role($_SESSION['user_email'], $_SESSION['user_role']);
if (!$user) {
    session_destroy();
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Dashboard - Community Connect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
</head>
<body class="jobseeker-dashboard">
    <header>
        <div class="top-bar">
            <div class="container">
                <div class="logo">Community<span>Connect</span> Job Seeker</div>
                <div class="user-info">
                    <i class="fas fa-user-graduate"></i>
                    <span>Welcome, <?php echo $_SESSION['user_name'] ?? 'Job Seeker'; ?></span>
                </div>
            </div>
        </div>
        
        <nav>
            <div class="container nav-container">
                <ul class="nav-links">
                    <li><a href="jobseeker-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="browse_jobs.php"><i class="fas fa-search"></i> Browse Jobs</a></li>
                    <li><a href="my_applications.php"><i class="fas fa-file-alt"></i> My Applications</a></li>
                    <li><a href="../profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                </ul>
                
                <ul class="nav-links">
                    <li><a href="../index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Job Seeker Dashboard</h1>
                <p>Manage your job search and applications</p>
            </div>
            
            <div class="stats-cards jobseeker-stats">
                <div class="stat-card">
                    <i class="fas fa-file-alt stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $app_count = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE jobseeker_id = " . $_SESSION['user_id'])->fetch_assoc()['count'];
                        echo $app_count;
                        ?>
                    </div>
                    <div class="stat-label">Total Applications</div>
                </div>
                
                <div class="stat-card secondary">
                    <i class="fas fa-clock stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $pending_count = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE jobseeker_id = " . $_SESSION['user_id'] . " AND status = 'pending'")->fetch_assoc()['count'];
                        echo $pending_count;
                        ?>
                    </div>
                    <div class="stat-label">Pending Reviews</div>
                </div>
                
                <div class="stat-card success">
                    <i class="fas fa-check-circle stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $accepted_count = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE jobseeker_id = " . $_SESSION['user_id'] . " AND status = 'accepted'")->fetch_assoc()['count'];
                        echo $accepted_count;
                        ?>
                    </div>
                    <div class="stat-label">Accepted</div>
                </div>
            </div>

            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='browse_jobs.php'">
                    <i class="fas fa-search"></i>
                    <h3>Find Jobs</h3>
                    <p>Browse new opportunities</p>
                </div>
                <div class="action-card" onclick="window.location.href='../profile.php'">
                    <i class="fas fa-file-alt"></i>
                    <h3>My Resume</h3>
                    <p>Update your profile</p>
                </div>
                <div class="action-card" onclick="window.location.href='my_applications.php'">
                    <i class="fas fa-tasks"></i>
                    <h3>Applications</h3>
                    <p>Track your applications</p>
                </div>
            </div>
            
            <!-- Recent Applications Section -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Applications</h2>
                    <a href="my_applications.php" class="btn primary">View All Applications</a>
                </div>
                
                <div class="data-list">
                    <?php
                    $recent_apps = $conn->query("
                        SELECT ja.*, j.title, j.company 
                        FROM job_applications ja 
                        JOIN jobs j ON ja.job_id = j.id 
                        WHERE ja.jobseeker_id = " . $_SESSION['user_id'] . " 
                        ORDER BY ja.applied_at DESC 
                        LIMIT 3
                    ");
                    
                    if ($recent_apps->num_rows > 0) {
                        while($app = $recent_apps->fetch_assoc()) {
                            echo '
                            <div class="data-item">
                                <div class="data-info">
                                    <h3>' . htmlspecialchars($app['title']) . '</h3>
                                    <div class="data-meta">
                                        <span><i class="fas fa-building"></i> ' . htmlspecialchars($app['company']) . '</span>
                                        <span><i class="fas fa-calendar"></i> Applied: ' . date('M j, Y', strtotime($app['applied_at'])) . '</span>
                                    </div>
                                </div>
                                <div class="data-actions">
                                    <span class="status ' . $app['status'] . '">' . ucfirst($app['status']) . '</span>
                                    <a href="view_job.php?id=' . $app['job_id'] . '" class="btn info">View</a>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<div class="empty-state">No applications yet. <a href="browse_jobs.php">Start applying for jobs!</a></div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Community Connect</h3>
                    <p>Connecting job seekers with opportunities in our community.</p>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="browse_jobs.php">Browse Jobs</a></li>
                        <li><a href="../index.php?page=news">News</a></li>
                        <li><a href="../index.php?page=contact">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2023 Community Connect. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Make action cards clickable
            const actionCards = document.querySelectorAll('.action-card');
            actionCards.forEach(card => {
                card.style.cursor = 'pointer';
            });
        });
    </script>
</body>
</html>