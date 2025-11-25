<?php
$page_title = "Manage News";
require_once '../config.php';  
require_admin();

// Handle news actions
if (isset($_POST['add_news'])) {
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);
    $image_url = sanitize_input($_POST['image_url']);
    
    $stmt = $conn->prepare("INSERT INTO news (title, content, image_url, author_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $title, $content, $image_url, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'News article added successfully'];
}

if (isset($_POST['delete_news'])) {
    $news_id = intval($_POST['news_id']);
    $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
    $stmt->bind_param("i", $news_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'News article deleted successfully'];
}

// Fetch news articles
$news = $conn->query("SELECT n.*, u.name as author_name FROM news n LEFT JOIN users u ON n.author_id = u.id ORDER BY n.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage News - Admin Dashboard</title>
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
                    <li><a href="admin_news.php" class="active"><i class="fas fa-newspaper"></i> News</a></li>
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
            <h1>Manage News</h1>
            <p>Add and manage news articles</p>
        </div>

        <div class="admin-content">
            <!-- Add News Form -->
            <div class="dashboard-section">
                <h3>Add New Article</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Image URL (optional)</label>
                        <input type="url" name="image_url" class="form-control" placeholder="assets/images/news1.jpg">
                    </div>
                    <button type="submit" name="add_news" class="btn primary">Add News</button>
                </form>
            </div>

            <!-- News List -->
            <div class="dashboard-section">
                <h3>Existing News Articles</h3>
                <?php while ($article = $news->fetch_assoc()): ?>
                <div class="data-item">
                    <div class="data-info">
                        <h4><?= htmlspecialchars($article['title']) ?></h4>
                        <p><?= nl2br(htmlspecialchars(substr($article['content'], 0, 200))) ?>...</p>
                        <div class="data-meta">
                            <span><i class="fas fa-user"></i> By <?= htmlspecialchars($article['author_name']) ?></span>
                            <span><i class="fas fa-calendar"></i> <?= date('M j, Y', strtotime($article['created_at'])) ?></span>
                        </div>
                    </div>
                    <div class="data-actions">
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this news article?');">
                            <input type="hidden" name="news_id" value="<?= $article['id'] ?>">
                            <button type="submit" name="delete_news" class="btn danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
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