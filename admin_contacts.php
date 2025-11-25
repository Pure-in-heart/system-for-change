<?php
$page_title = "Manage Contacts";
require_once '../config.php';
require_admin();

// Handle response
if (isset($_POST['respond_contact'])) {
    $contact_id = intval($_POST['contact_id']);
    $response = sanitize_input($_POST['response']);
    
    $stmt = $conn->prepare("UPDATE contacts SET response = ?, responded_by = ?, responded_at = NOW(), status = 'responded' WHERE id = ?");
    $stmt->bind_param("sii", $response, $_SESSION['user_id'], $contact_id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Response sent successfully'];
}

// Fetch contact queries
$contacts = $conn->query("
    SELECT c.*, u.name as responder_name 
    FROM contacts c 
    LEFT JOIN users u ON c.responded_by = u.id 
    ORDER BY c.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Contacts - Admin Dashboard</title>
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
                    <li><a href="admin_contacts.php" class="active"><i class="fas fa-envelope"></i> Contacts</a></li>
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
            <h1>Manage Contact Queries</h1>
            <p>Respond to user inquiries</p>
        </div>

        <div class="contacts-list">
            <?php while ($contact = $contacts->fetch_assoc()): ?>
            <div class="contact-item <?= $contact['status'] == 'pending' ? 'pending' : 'responded' ?>">
                <div class="contact-header">
                    <h3><?= htmlspecialchars($contact['subject']) ?></h3>
                    <span class="status-badge status-<?= $contact['status'] ?>">
                        <?= ucfirst($contact['status']) ?>
                    </span>
                </div>
                
                <div class="contact-details">
                    <p><strong>From:</strong> <?= htmlspecialchars($contact['name']) ?> (<?= htmlspecialchars($contact['email']) ?>)</p>
                    <?php if ($contact['phone']): ?>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($contact['phone']) ?></p>
                    <?php endif; ?>
                    <?php if ($contact['location']): ?>
                    <p><strong>Location:</strong> <?= htmlspecialchars($contact['location']) ?></p>
                    <?php endif; ?>
                    <p><strong>Message:</strong></p>
                    <div class="message-content">
                        <?= nl2br(htmlspecialchars($contact['message'])) ?>
                    </div>
                </div>

                <?php if ($contact['status'] == 'pending'): ?>
                <div class="contact-response">
                    <form method="POST">
                        <input type="hidden" name="contact_id" value="<?= $contact['id'] ?>">
                        <div class="form-group">
                            <label>Your Response:</label>
                            <textarea name="response" rows="4" required placeholder="Type your response here..."></textarea>
                        </div>
                        <button type="submit" name="respond_contact" class="btn primary">Send Response</button>
                    </form>
                </div>
                <?php else: ?>
                <div class="contact-response existing">
                    <h4>Response (by <?= htmlspecialchars($contact['responder_name']) ?> on <?= date('M j, Y', strtotime($contact['responded_at'])) ?>):</h4>
                    <div class="response-content">
                        <?= nl2br(htmlspecialchars($contact['response'])) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <style>
    .contacts-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .contact-item {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .contact-item.pending {
        border-left: 4px solid #f59e0b;
    }

    .contact-item.responded {
        border-left: 4px solid #10b981;
    }

    .contact-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .contact-header h3 {
        margin: 0;
        flex: 1;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-responded { background: #d1fae5; color: #065f46; }

    .contact-details {
        margin-bottom: 1.5rem;
    }

    .message-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 5px;
        margin-top: 0.5rem;
    }

    .contact-response {
        border-top: 1px solid #eee;
        padding-top: 1.5rem;
    }

    .contact-response.existing .response-content {
        background: #f0f9ff;
        padding: 1rem;
        border-radius: 5px;
        margin-top: 0.5rem;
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