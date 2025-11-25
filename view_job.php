<?php
$page_title = "Job Details";
require_once '../config.php';  
require_jobseeker();

$job_id = $_GET['id'] ?? null;
$jobseeker_id = $_SESSION['user_id'];

if (!$job_id) {
    header('Location: browse_jobs.php');
    exit();
}

// Fetch job details
$job = $conn->query("
    SELECT j.*, u.name as employer_name,
           EXISTS(SELECT 1 FROM job_applications WHERE job_id = j.id AND jobseeker_id = $jobseeker_id) as has_applied
    FROM jobs j 
    LEFT JOIN users u ON j.posted_by = u.id 
    WHERE j.id = $job_id
")->fetch_assoc();

if (!$job) {
    header('Location: browse_jobs.php');
    exit();
}

// Handle application
if (isset($_POST['apply_job']) && !$job['has_applied']) {
    $cover_letter = sanitize_input($_POST['cover_letter']);
    
    $stmt = $conn->prepare("INSERT INTO job_applications (job_id, jobseeker_id, cover_letter) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $job_id, $jobseeker_id, $cover_letter);
    
    if ($stmt->execute()) {
        $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Application submitted successfully!'];
        header('Location: my_applications.php');
        exit();
    }
    $stmt->close();
}

$days_left = ceil((strtotime($job['application_deadline']) - time()) / (60 * 60 * 24));
$is_expired = $days_left < 0;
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
        <h1>Job Details</h1>
        <p>View complete job information</p>
    </div>

    <div class="job-detail-card">
        <div class="job-header">
            <h2><?= htmlspecialchars($job['title']) ?></h2>
            <div class="job-meta">
                <span class="company"><?= htmlspecialchars($job['company']) ?></span>
                <span class="location"><?= htmlspecialchars($job['location']) ?></span>
                <span class="salary"><?= htmlspecialchars($job['salary_range']) ?></span>
            </div>
        </div>
        
        <div class="job-details">
            <div class="detail-section">
                <h3>Job Description</h3>
                <div class="detail-content">
                    <?= nl2br(htmlspecialchars($job['description'])) ?>
                </div>
            </div>
            
            <div class="detail-section">
                <h3>Requirements</h3>
                <div class="detail-content">
                    <?= nl2br(htmlspecialchars($job['requirements'])) ?>
                </div>
            </div>
            
            <div class="detail-section">
                <h3>Application Information</h3>
                <div class="detail-content">
                    <p><strong>Contact Email:</strong> <?= htmlspecialchars($job['contact_email']) ?></p>
                    <p><strong>Application Deadline:</strong> <?= date('M j, Y g:i A', strtotime($job['application_deadline'])) ?></p>
                    <p><strong>Time Left:</strong> 
                        <span class="<?= $is_expired ? 'text-danger' : 'text-success' ?>">
                            <?= $is_expired ? 'Expired' : $days_left . ' days' ?>
                        </span>
                    </p>
                    <p><strong>Posted by:</strong> <?= htmlspecialchars($job['employer_name']) ?></p>
                    <p><strong>Posted on:</strong> <?= date('M j, Y', strtotime($job['created_at'])) ?></p>
                </div>
            </div>
        </div>
        
        <div class="job-actions">
            <?php if ($job['has_applied']): ?>
                <div class="applied-message">
                    <i class='bx bx-check-circle'></i>
                    <span>You have already applied for this position</span>
                </div>
                <a href="my_applications.php" class="btn-secondary">View My Applications</a>
            <?php elseif ($is_expired): ?>
                <div class="expired-message">
                    <i class='bx bx-time'></i>
                    <span>This job posting has expired</span>
                </div>
            <?php else: ?>
                <button type="button" class="btn-primary apply-btn">Apply Now</button>
            <?php endif; ?>
            
            <a href="browse_jobs.php" class="btn-secondary">Back to Jobs</a>
        </div>
    </div>
    
    <!-- Application Form -->
    <?php if (!$job['has_applied'] && !$is_expired): ?>
    <div class="application-form-section" id="application-form" style="display: none;">
        <div class="form-card">
            <h3>Apply for <?= htmlspecialchars($job['title']) ?></h3>
            <form method="POST">
                <div class="form-group">
                    <label>Cover Letter *</label>
                    <textarea name="cover_letter" rows="8" required placeholder="Explain why you're a good fit for this position. Include your relevant experience, skills, and why you're interested in this role..."></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-secondary cancel-btn">Cancel</button>
                    <button type="submit" name="apply_job" class="btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.job-detail-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.detail-section {
    margin-bottom: 2rem;
}

.detail-section h3 {
    color: var(--primary);
    margin-bottom: 1rem;
    border-bottom: 2px solid #eee;
    padding-bottom: 0.5rem;
}

.detail-content {
    line-height: 1.6;
}

.applied-message,
.expired-message {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    border-radius: 5px;
    margin-bottom: 1rem;
}

.applied-message {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.expired-message {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
}

.text-danger { color: #ef4444; }
.text-success { color: #10b981; }

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 1.5rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const applyBtn = document.querySelector('.apply-btn');
    const cancelBtn = document.querySelector('.cancel-btn');
    const applicationForm = document.getElementById('application-form');
    
    if (applyBtn) {
        applyBtn.addEventListener('click', function() {
            applicationForm.style.display = 'block';
            this.style.display = 'none';
            applicationForm.scrollIntoView({ behavior: 'smooth' });
        });
    }
    
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            applicationForm.style.display = 'none';
            applyBtn.style.display = 'inline-block';
        });
    }
});
</script>

</body>
</html>