<?php
$page_title = "My Applications";
require_once '../config.php';  
require_jobseeker();

$jobseeker_id = $_SESSION['user_id'];

// Fetch applications
$applications = $conn->query("
    SELECT ja.*, j.title, j.company, j.location, j.application_deadline 
    FROM job_applications ja 
    JOIN jobs j ON ja.job_id = j.id 
    WHERE ja.jobseeker_id = $jobseeker_id 
    ORDER BY ja.applied_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - Community Connect</title>
    <link rel="stylesheet" href="../dashboard.css">
</head>
<body>
<div class="container">
    <div class="page-header">
        <h1>My Applications</h1>
        <p>Track your job applications</p>
    </div>

    <div class="applications-container">
        <?php if ($applications->num_rows > 0): ?>
            <?php while ($application = $applications->fetch_assoc()): 
                $is_expired = strtotime($application['application_deadline']) < time();
            ?>
            <div class="application-card <?= $is_expired ? 'job-expired' : '' ?>">
                <div class="application-header">
                    <h3><?= htmlspecialchars($application['title']) ?></h3>
                    <span class="application-date">
                        Applied: <?= date('M j, Y g:i A', strtotime($application['applied_at'])) ?>
                    </span>
                </div>
                
                <div class="application-details">
                    <p><strong>Company:</strong> <?= htmlspecialchars($application['company']) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($application['location']) ?></p>
                    <p><strong>Application Deadline:</strong> <?= date('M j, Y', strtotime($application['application_deadline'])) ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-<?= $application['status'] ?>">
                            <?= ucfirst($application['status']) ?>
                        </span>
                    </p>
                    
                    <?php if ($application['cover_letter']): ?>
                    <div class="cover-letter">
                        <p><strong>Your Cover Letter:</strong></p>
                        <div class="cover-letter-content">
                            <?= nl2br(htmlspecialchars($application['cover_letter'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($is_expired): ?>
                <div class="application-note">
                    <i class='bx bx-info-circle'></i>
                    <span>This job posting has expired.</span>
                </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class='bx bx-file'></i>
                <h3>No Applications</h3>
                <p>You haven't applied for any jobs yet. Start browsing available jobs!</p>
                <a href="browse_jobs.php" class="btn-primary">Browse Jobs</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.application-note {
    background: #fef3c7;
    border: 1px solid #f59e0b;
    border-radius: 5px;
    padding: 1rem;
    margin-top: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #92400e;
}
</style>

</body>
</html>