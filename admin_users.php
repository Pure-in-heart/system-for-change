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

// Handle user actions
if (isset($_POST['ban_user'])) {
    $user_id = intval($_POST['user_id']);
    $user_email = sanitize_input($_POST['user_email']);
    $user_role = sanitize_input($_POST['user_role']);
    
    $stmt = $conn->prepare("UPDATE users SET status = 'banned' WHERE id = ? AND role != 'admin'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'User banned successfully'];
}

if (isset($_POST['activate_user'])) {
    $user_id = intval($_POST['user_id']);
    $user_email = sanitize_input($_POST['user_email']);
    $user_role = sanitize_input($_POST['user_role']);
    
    $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'User activated successfully'];
}

if (isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    $user_email = sanitize_input($_POST['user_email']);
    $user_role = sanitize_input($_POST['user_role']);
    
    // Start transaction for data consistency
    $conn->begin_transaction();
    
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        $conn->commit();
        $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'User deleted successfully'];
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'Error deleting user: ' . $e->getMessage()];
    }
}

// Fetch users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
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
                    <li><a href="admin_users.php" class="active"><i class="fas fa-users"></i> Users</a></li>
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
                <h1>Manage Users</h1>
                <p>Manage employers and job seekers</p>
            </div>

            <div class="dashboard-section">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Profile Completed</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['name'] . ' ' . $user['surname']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="role-badge role-<?= $user['role'] ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="status status-<?= $user['status'] ?>">
                                    <?= ucfirst($user['status']) ?>
                                </span>
                            </td>
                            <td><?= $user['profile_completed'] ? 'Yes' : 'No' ?></td>
                            <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                            <td class="data-actions">
                                <?php if ($user['role'] != 'admin'): ?>
                                    <?php if ($user['status'] == 'active'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <input type="hidden" name="user_email" value="<?= $user['email'] ?>">
                                            <input type="hidden" name="user_role" value="<?= $user['role'] ?>">
                                            <button type="submit" name="ban_user" class="btn warning btn-sm">Ban</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <input type="hidden" name="user_email" value="<?= $user['email'] ?>">
                                            <input type="hidden" name="user_role" value="<?= $user['role'] ?>">
                                            <button type="submit" name="activate_user" class="btn success btn-sm">Activate</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user? This will remove data from all tables.');">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <input type="hidden" name="user_email" value="<?= $user['email'] ?>">
                                        <input type="hidden" name="user_role" value="<?= $user['role'] ?>">
                                        <button type="submit" name="delete_user" class="btn danger btn-sm">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: var(--gray); font-size: 0.9rem;">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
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
</body>
</html>