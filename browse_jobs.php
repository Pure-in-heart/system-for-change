<?php
$page_title = "Browse Jobs";
require_once '../config.php';  
require_jobseeker();

$jobseeker_id = $_SESSION['user_id'];

// Handle job application
if (isset($_POST['apply_job'])) {
    $job_id = intval($_POST['job_id']);
    $cover_letter = sanitize_input($_POST['cover_letter']);
    
    // Check if already applied
    $check = $conn->prepare("SELECT id FROM job_applications WHERE job_id = ? AND jobseeker_id = ?");
    $check->bind_param("ii", $job_id, $jobseeker_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO job_applications (job_id, jobseeker_id, cover_letter) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $job_id, $jobseeker_id, $cover_letter);
        
        if ($stmt->execute()) {
            $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Application submitted successfully!'];
        }
        $stmt->close();
    } else {
        $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'You have already applied for this job.'];
    }
    $check->close();
}

// Fetch active jobs
$jobs = $conn->query("
    SELECT j.*, u.name as employer_name, 
           EXISTS(SELECT 1 FROM job_applications WHERE job_id = j.id AND jobseeker_id = $jobseeker_id) as has_applied
    FROM jobs j 
    LEFT JOIN users u ON j.posted_by = u.id 
    WHERE j.status = 'active' AND j.application_deadline > NOW() 
    ORDER BY j.created_at DESC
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
        <h1>Browse Jobs</h1>
        <p>Find your next opportunity</p>
    </div>

    <div class="jobs-list">
        <?php while ($job = $jobs->fetch_assoc()): 
            $days_left = ceil((strtotime($job['application_deadline']) - time()) / (60 * 60 * 24));
        ?>
        <div class="job-card">
            <div class="job-header">
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <div class="job-meta">
                    <span class="company"><?= htmlspecialchars($job['company']) ?></span>
                    <span class="location"><?= htmlspecialchars($job['location']) ?></span>
                    <span class="salary"><?= htmlspecialchars($job['salary_range']) ?></span>
                </div>
            </div>
            
            <div class="job-details">
                <p><strong>Description:</strong> <?= nl2br(htmlspecialchars(substr($job['description'], 0, 200))) ?>...</p>
                <p><strong>Requirements:</strong> <?= nl2br(htmlspecialchars(substr($job['requirements'], 0, 150))) ?>...</p>
                <p><strong>Contact:</strong> <?= htmlspecialchars($job['contact_email']) ?></p>
                <p><strong>Deadline:</strong> <?= date('M j, Y g:i A', strtotime($job['application_deadline'])) ?> 
                   (<?= $days_left > 0 ? $days_left . ' days left' : 'Today' ?>)</p>
                <p><strong>Posted by:</strong> <?= htmlspecialchars($job['employer_name']) ?></p>
            </div>
            
            <div class="job-actions">
                <?php if ($job['has_applied']): ?>
                    <span class="applied-badge">Already Applied</span>
                <?php else: ?>
                    <button type="button" class="btn-primary apply-btn" data-job-id="<?= $job['id'] ?>">Apply Now</button>
                <?php endif; ?>
                
                <a href="view_job.php?id=<?= $job['id'] ?>" class="btn-secondary">View Details</a>
            </div>
            
            <!-- Application Modal -->
            <div class="application-modal" id="modal-<?= $job['id'] ?>">
                <div class="modal-content">
                    <h3>Apply for <?= htmlspecialchars($job['title']) ?></h3>
                    <form method="POST">
                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                        <div class="form-group">
                            <label>Cover Letter</label>
                            <textarea name="cover_letter" rows="6" required placeholder="Explain why you're a good fit for this position..."></textarea>
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn-secondary cancel-btn">Cancel</button>
                            <button type="submit" name="apply_job" class="btn-primary">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        
        <?php if ($jobs->num_rows == 0): ?>
        <div class="empty-state">
            <i class='bx bx-search'></i>
            <h3>No Jobs Available</h3>
            <p>There are currently no active job postings. Please check back later.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.applied-badge {
    background: #10b981;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
}

.application-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.application-modal.active {
    display: flex;
}

.modal-content {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 1.5rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Application modal functionality
    const applyButtons = document.querySelectorAll('.apply-btn');
    const cancelButtons = document.querySelectorAll('.cancel-btn');
    
    applyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const jobId = this.getAttribute('data-job-id');
            const modal = document.getElementById(`modal-${jobId}`);
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });
    
    cancelButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.application-modal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        });
    });
    
    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('application-modal')) {
            e.target.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
});
</script>

</body>
</html>