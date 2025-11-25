<?php
$page_title = "Manage Site Content";
require_once '../config.php';  
require_admin();

// Handle content updates
if (isset($_POST['update_content'])) {
    $page_type = sanitize_input($_POST['page_type']);
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);
    
    // Check if content exists
    $check = $conn->prepare("SELECT id FROM site_content WHERE page_type = ?");
    $check->bind_param("s", $page_type);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE site_content SET title = ?, content = ?, updated_by = ?, updated_at = NOW() WHERE page_type = ?");
        $stmt->bind_param("ssis", $title, $content, $_SESSION['user_id'], $page_type);
    } else {
        $stmt = $conn->prepare("INSERT INTO site_content (page_type, title, content, updated_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $page_type, $title, $content, $_SESSION['user_id']);
    }
    
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Content updated successfully'];
}

// Fetch current content
$about_content = $conn->query("SELECT * FROM site_content WHERE page_type = 'about'")->fetch_assoc();
$contact_content = $conn->query("SELECT * FROM site_content WHERE page_type = 'contact'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Site Content - Admin Dashboard</title>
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
                    <li><a href="admin_content.php" class="active"><i class="fas fa-cog"></i> Content</a></li>
                    <li><a href="admin_reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                    <li><a href="../index.php"><i class="fas fa-home"></i> Site</a></li>
                    <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h1>Manage Site Content</h1>
            <p>Update about and contact page content</p>
        </div>

        <div class="content-editor">
            <!-- About Page Editor -->
            <div class="dashboard-section">
                <h3>About Page Content</h3>
                <form method="POST">
                    <input type="hidden" name="page_type" value="about">
                    <div class="form-group">
                        <label>Page Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($about_content['title'] ?? 'About Us') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" class="form-control" rows="10" required><?= htmlspecialchars($about_content['content'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="update_content" class="btn primary">Update About Page</button>
                </form>
            </div>

            <!-- Contact Page Editor -->
            <div class="dashboard-section">
                <h3>Contact Page Content</h3>
                <form method="POST">
                    <input type="hidden" name="page_type" value="contact">
                    <div class="form-group">
                        <label>Page Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($contact_content['title'] ?? 'Contact Us') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" class="form-control" rows="10" required><?= htmlspecialchars($contact_content['content'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="update_content" class="btn primary">Update Contact Page</button>
                </form>
            </div>
        </div>
    </div>

    <style>
    .content-editor {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .form-group textarea {
        font-family: inherit;
        line-height: 1.6;
    }
    </style>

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