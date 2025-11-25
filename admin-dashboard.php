<?php
// Fix session warnings - put this at the VERY TOP
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 1800);
session_start();

// Include database configuration
require_once '../config.php';

// Check if user is logged in and has the correct role
if (!is_logged_in() || !has_role('admin')) {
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
    <title>Admin Dashboard - Community Connect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
</head>
<body class="admin-dashboard">
    <header>
        <div class="top-bar">
            <div class="container">
                <div class="logo">Community<span>Connect</span> Admin</div>
                <div class="user-info">
                    <i class="fas fa-user-shield"></i>
                    <span>Welcome, <?php echo $_SESSION['user_name'] ?? 'Administrator'; ?></span>
                </div>
            </div>
        </div>
        
        <nav>
            <div class="container nav-container">
                <ul class="nav-links">
                    <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="admin_users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="admin_jobs.php"><i class="fas fa-briefcase"></i> Jobs</a></li>
                    <li><a href="admin_news.php"><i class="fas fa-newspaper"></i> News</a></li>
                    <li><a href="admin_contacts.php"><i class="fas fa-envelope"></i> Contacts</a></li>
                </ul>
                
                <ul class="nav-links">
                    <li><a href="admin_content.php"><i class="fas fa-cog"></i> Content</a></li>
                    <li><a href="admin_reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                    <li><a href="../index.php"><i class="fas fa-home"></i> Site</a></li>
                    <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <p>Manage the entire Community Connect platform</p>
            </div>
            
            <div class="stats-cards admin-stats">
                <div class="stat-card">
                    <i class="fas fa-users stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
                        echo $user_count;
                        ?>
                    </div>
                    <div class="stat-label">Total Users</div>
                </div>
                
                <div class="stat-card secondary">
                    <i class="fas fa-briefcase stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $job_count = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE status = 'active'")->fetch_assoc()['count'];
                        echo $job_count;
                        ?>
                    </div>
                    <div class="stat-label">Active Jobs</div>
                </div>
                
                <div class="stat-card success">
                    <i class="fas fa-building stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $employer_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'employer'")->fetch_assoc()['count'];
                        echo $employer_count;
                        ?>
                    </div>
                    <div class="stat-label">Employers</div>
                </div>
                
                <div class="stat-card warning">
                    <i class="fas fa-file-alt stat-icon"></i>
                    <div class="stat-number">
                        <?php
                        $app_count = $conn->query("SELECT COUNT(*) as count FROM job_applications")->fetch_assoc()['count'];
                        echo $app_count;
                        ?>
                    </div>
                    <div class="stat-label">Applications</div>
                </div>
            </div>

            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='admin_users.php'">
                    <i class="fas fa-user-cog"></i>
                    <h3>Manage Users</h3>
                    <p>View and manage all users</p>
                </div>
                <div class="action-card" onclick="window.location.href='admin_jobs.php'">
                    <i class="fas fa-briefcase"></i>
                    <h3>Job Moderation</h3>
                    <p>Review and approve jobs</p>
                </div>
                <div class="action-card" onclick="window.location.href='admin_reports.php'">
                    <i class="fas fa-chart-pie"></i>
                    <h3>Reports</h3>
                    <p>View platform analytics</p>
                </div>
                <div class="action-card" onclick="window.location.href='admin_content.php'">
                    <i class="fas fa-cog"></i>
                    <h3>Content</h3>
                    <p>Manage site content</p>
                </div>
            </div>
            
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent User Registrations</h2>
                    <a href="admin_users.php" class="btn primary">View All Users</a>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Join Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_users = $conn->query("
                            SELECT * FROM users 
                            ORDER BY created_at DESC 
                            LIMIT 5
                        ");
                        
                        while ($user = $recent_users->fetch_assoc()) {
                            echo '
                            <tr>
                                <td>' . htmlspecialchars($user['name'] . ' ' . $user['surname']) . '</td>
                                <td>' . htmlspecialchars($user['email']) . '</td>
                                <td>
                                    <span class="role-badge role-' . $user['role'] . '">
                                        ' . ucfirst($user['role']) . '
                                    </span>
                                </td>
                                <td>' . date('M j, Y', strtotime($user['created_at'])) . '</td>
                                <td><span class="status ' . $user['status'] . '">' . ucfirst($user['status']) . '</span></td>
                                <td>
                                    <a href="admin_users.php" class="btn info btn-sm">Manage</a>
                                </td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Job Postings</h2>
                    <a href="admin_jobs.php" class="btn primary">View All Jobs</a>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Posted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_jobs = $conn->query("
                            SELECT j.*, u.name as employer_name 
                            FROM jobs j 
                            LEFT JOIN users u ON j.posted_by = u.id 
                            ORDER BY j.created_at DESC 
                            LIMIT 5
                        ");
                        
                        while ($job = $recent_jobs->fetch_assoc()) {
                            echo '
                            <tr>
                                <td>' . htmlspecialchars($job['title']) . '</td>
                                <td>' . htmlspecialchars($job['company']) . '</td>
                                <td>' . htmlspecialchars($job['location']) . '</td>
                                <td>' . date('M j, Y', strtotime($job['created_at'])) . '</td>
                                <td><span class="status-' . $job['status'] . '">' . ucfirst($job['status']) . '</span></td>
                                <td>
                                    <a href="admin_jobs.php" class="btn info btn-sm">Manage</a>
                                </td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Community Connect</h3>
                    <p>Platform administration and management system.</p>
                </div>
                
                <div class="footer-column">
                    <h3>Admin Links</h3>
                    <ul class="footer-links">
                        <li><a href="admin_users.php">User Management</a></li>
                        <li><a href="admin_jobs.php">Job Moderation</a></li>
                        <li><a href="admin_content.php">Content Management</a></li>
                        <li><a href="admin_reports.php">Reports</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul class="footer-links">
                        <li><a href="../index.php?page=contact">Contact Support</a></li>
                        <li><a href="../index.php">Back to Site</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2023 Community Connect Admin System. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add interactivity to admin dashboard
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('click', function() {
                    const label = this.querySelector('.stat-label').textContent;
                    // Navigate to appropriate page based on label
                    if (label.includes('Users')) window.location.href = 'admin_users.php';
                    else if (label.includes('Jobs')) window.location.href = 'admin_jobs.php';
                    else if (label.includes('Employers')) window.location.href = 'admin_users.php?filter=employer';
                    else if (label.includes('Applications')) window.location.href = 'admin_reports.php';
                });
            });
        });
    </script>
</body>
</html>