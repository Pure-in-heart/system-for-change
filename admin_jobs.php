<?php
$page_title = "Manage Jobs";
require_once '../config.php';  
require_admin();

// Handle job actions
if (isset($_POST['delete_job'])) {
    $job_id = intval($_POST['job_id']);
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Job deleted successfully'];
}

if (isset($_POST['toggle_job'])) {
    $job_id = intval($_POST['job_id']);
    $stmt = $conn->prepare("UPDATE jobs SET status = IF(status = 'active', 'closed', 'active') WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Job status updated'];
}

// Fetch jobs with employer info
$jobs = $conn->query("
    SELECT j.*, u.name as employer_name, u.email as employer_email 
    FROM jobs j 
    LEFT JOIN users u ON j.posted_by = u.id 
    ORDER BY j.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - Admin Dashboard</title>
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
                    <li><a href="admin_jobs.php" class="active"><i class="fas fa-briefcase"></i> Jobs</a></li>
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

    <div class="container">
        <div class="dashboard-header">
            <h1>Manage Jobs</h1>
            <p>Manage job postings from employers</p>
        </div>

        <div class="dashboard-section">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Employer</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Posted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($job = $jobs->fetch_assoc()): 
                        $is_expired = strtotime($job['application_deadline']) < time();
                    ?>
                    <tr class="<?= $is_expired ? 'job-expired' : '' ?>">
                        <td><?= htmlspecialchars($job['title']) ?></td>
                        <td><?= htmlspecialchars($job['company']) ?></td>
                        <td><?= htmlspecialchars($job['location']) ?></td>
                        <td><?= htmlspecialchars($job['employer_name']) ?></td>
                        <td><?= date('M j, Y', strtotime($job['application_deadline'])) ?></td>
                        <td>
                            <span class="status-<?= $job['status'] ?>">
                                <?= ucfirst($job['status']) ?>
                                <?= $is_expired ? ' (Expired)' : '' ?>
                            </span>
                        </td>
                        <td><?= date('M j, Y', strtotime($job['created_at'])) ?></td>
                        <td class="data-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                <button type="submit" name="toggle_job" class="btn warning btn-sm">
                                    <?= $job['status'] == 'active' ? 'Close' : 'Open' ?>
                                </button>
                            </form>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                <button type="submit" name="delete_job" class="btn danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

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
</body>
</html>