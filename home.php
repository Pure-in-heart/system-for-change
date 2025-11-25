<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Community Connect</h1>
        <p>Connecting job seekers with employers in our local community</p>
        <div class="hero-buttons">
            <?php if (!is_logged_in()): ?>
                <button class="btn-primary login-btn-modal">Get Started</button>
                <a href="index.php?page=about" class="btn-secondary">Learn More</a>
            <?php else: ?>
                <?php if (is_jobseeker()): ?>
                    <a href="jobseeker/browse_jobs.php" class="btn-primary">Browse Jobs</a>
                <?php elseif (is_employer()): ?>
                    <a href="employer/post_job.php" class="btn-primary">Post a Job</a>
                <?php elseif (is_admin()): ?>
                    <a href="admin/admin_dashboard.php" class="btn-primary">Admin Dashboard</a>
                <?php endif; ?>
                <a href="index.php?page=about" class="btn-secondary">Learn More</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Why Choose Community Connect?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class='bx bx-search-alt'></i>
                <h3>Find Local Jobs</h3>
                <p>Discover opportunities in your community with local employers</p>
            </div>
            <div class="feature-card">
                <i class='bx bx-briefcase'></i>
                <h3>Hire Local Talent</h3>
                <p>Connect with qualified candidates from your area</p>
            </div>
            <div class="feature-card">
                <i class='bx bx-chat'></i>
                <h3>Community Focused</h3>
                <p>Built to strengthen local economies and communities</p>
            </div>
        </div>
    </div>
</section>

<?php
// Show recent jobs for everyone
$recent_jobs = $conn->query("
    SELECT j.*, u.name as employer_name 
    FROM jobs j 
    LEFT JOIN users u ON j.posted_by = u.id 
    WHERE j.status = 'active' AND j.application_deadline > NOW() 
    ORDER BY j.created_at DESC 
    LIMIT 3
");

if ($recent_jobs->num_rows > 0):
?>
<section class="recent-jobs">
    <div class="container">
        <h2>Recent Job Postings</h2>
        <div class="jobs-grid">
            <?php while ($job = $recent_jobs->fetch_assoc()): ?>
            <div class="job-card-small">
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <p class="company"><?= htmlspecialchars($job['company']) ?></p>
                <p class="location"><?= htmlspecialchars($job['location']) ?></p>
                <p class="salary"><?= htmlspecialchars($job['salary_range']) ?></p>
                <div class="job-actions">
                    <?php if (is_logged_in() && is_jobseeker()): ?>
                        <a href="jobseeker/view_job.php?id=<?= $job['id'] ?>" class="btn-primary">View Details</a>
                    <?php else: ?>
                        <button class="btn-primary login-btn-modal">View Details</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="view-all-jobs">
            <a href="index.php?page=jobs" class="btn-secondary">View All Jobs</a>
        </div>
    </div>
</section>
<?php endif; ?>

<style>
.hero {
    min-height: 80vh;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/background.jpg') no-repeat center center;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}

.hero-content h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.hero-content p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

.hero-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.features {
    padding: 4rem 0;
    background: var(--light);
}

.features h2 {
    text-align: center;
    margin-bottom: 3rem;
    font-size: 2.5rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.feature-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.feature-card i {
    font-size: 3rem;
    color: var(--primary);
    margin-bottom: 1rem;
}

.recent-jobs {
    padding: 4rem 0;
}

.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.job-card-small {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.job-card-small h3 {
    margin-bottom: 0.5rem;
    color: var(--primary);
}

.job-card-small .company {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 0.25rem;
}

.job-card-small .location,
.job-card-small .salary {
    color: var(--secondary);
    margin-bottom: 0.25rem;
}

.view-all-jobs {
    text-align: center;
}
</style>