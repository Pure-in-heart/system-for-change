<?php
$jobs = $conn->query("
    SELECT j.*, u.name as employer_name 
    FROM jobs j 
    LEFT JOIN users u ON j.posted_by = u.id 
    WHERE j.status = 'active' AND j.application_deadline > NOW() 
    ORDER BY j.created_at DESC
");
?>

<section class="page-header">
    <div class="container">
        <h1>Available Jobs</h1>
        <p>Find your next opportunity in our community</p>
    </div>
</section>

<section class="jobs-section">
    <div class="container">
        <?php if (is_logged_in() && !is_profile_completed() && !is_admin()): ?>
        <div class="profile-warning">
            <i class='bx bx-error'></i>
            <div>
                <strong>Complete your profile</strong>
                <p>You need to complete your profile before you can apply for jobs.</p>
                <a href="profile_setup.php" class="btn-primary">Complete Profile</a>
            </div>
        </div>
        <?php endif; ?>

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
                    <p><strong>Deadline:</strong> <?= date('M j, Y', strtotime($job['application_deadline'])) ?> (<?= $days_left ?> days left)</p>
                    <p><strong>Contact:</strong> <?= htmlspecialchars($job['contact_email']) ?></p>
                </div>
                
                <div class="job-actions">
                    <?php if (is_logged_in() && is_jobseeker() && is_profile_completed()): ?>
                        <a href="jobseeker/view_job.php?id=<?= $job['id'] ?>" class="btn-primary">Apply Now</a>
                    <?php elseif (is_logged_in() && is_jobseeker()): ?>
                        <button class="btn-primary" disabled title="Complete your profile to apply">Complete Profile to Apply</button>
                    <?php else: ?>
                        <button class="btn-primary login-btn-modal">Login to Apply</button>
                    <?php endif; ?>
                    <a href="jobseeker/view_job.php?id=<?= $job['id'] ?>" class="btn-secondary">View Details</a>
                </div>
            </div>
            <?php endwhile; ?>
            
            <?php if ($jobs->num_rows == 0): ?>
            <div class="empty-state">
                <i class='bx bx-briefcase'></i>
                <h3>No Jobs Available</h3>
                <p>There are currently no active job postings. Please check back later.</p>
                <?php if (is_employer()): ?>
                    <a href="employer/post_job.php" class="btn-primary">Post a Job</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.jobs-section {
    padding: 2rem 0;
}

.profile-warning {
    background: #fef3c7;
    border: 1px solid #f59e0b;
    border-radius: 8px;
    padding: 1rem 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    color: #92400e;
}

.profile-warning i {
    font-size: 2rem;
}

.profile-warning strong {
    display: block;
    margin-bottom: 0.25rem;
}

.jobs-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.job-card {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.job-header {
    margin-bottom: 1rem;
}

.job-header h3 {
    margin-bottom: 0.5rem;
    color: var(--primary);
}

.job-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.job-meta span {
    padding: 0.25rem 0.75rem;
    background: var(--light);
    border-radius: 20px;
    font-size: 0.9rem;
    color: var(--secondary);
}

.job-details {
    margin-bottom: 1.5rem;
}

.job-details p {
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

.job-actions {
    display: flex;
    gap: 1rem;
}
</style>