<?php
$about_content = $conn->query("SELECT * FROM site_content WHERE page_type = 'about'")->fetch_assoc();
?>

<section class="page-header">
    <div class="container">
        <h1>About Community Connect</h1>
        <p>Learn more about our mission and vision</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-content">
            <?php if ($about_content): ?>
                <?= $about_content['content'] ?>
            <?php else: ?>
                <h2>Welcome to Community Connect</h2>
                <p>We are a platform dedicated to connecting job seekers with employers in our local community. Our mission is to bridge the gap between talent and opportunity.</p>
                
                <p>Whether you're looking for your next career move or seeking qualified candidates for your organization, Community Connect provides the tools and resources you need.</p>
                
                <h3>Our Mission</h3>
                <p>To strengthen local communities by facilitating meaningful employment connections and supporting economic growth through accessible job matching services.</p>
                
                <h3>Our Vision</h3>
                <p>A world where every community member has access to meaningful employment opportunities, and every employer can find the talent they need to grow.</p>
                
                <h3>Why Choose Us?</h3>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class='bx bx-target-lock'></i>
                        <h4>Local Focus</h4>
                        <p>We specialize in connecting local talent with local opportunities.</p>
                    </div>
                    <div class="feature-item">
                        <i class='bx bx-shield-alt'></i>
                        <h4>Trusted Platform</h4>
                        <p>Verified employers and authenticated job seekers ensure quality connections.</p>
                    </div>
                    <div class="feature-item">
                        <i class='bx bx-support'></i>
                        <h4>Community Support</h4>
                        <p>We're committed to supporting our local economy and workforce.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.about-section {
    padding: 2rem 0;
}

.about-content {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    line-height: 1.6;
}

.about-content h2 {
    color: var(--primary);
    margin-bottom: 1rem;
}

.about-content h3 {
    color: var(--dark);
    margin: 2rem 0 1rem 0;
    border-bottom: 2px solid #eee;
    padding-bottom: 0.5rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.feature-item {
    text-align: center;
    padding: 1.5rem;
}

.feature-item i {
    font-size: 2.5rem;
    color: var(--primary);
    margin-bottom: 1rem;
}

.feature-item h4 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}
</style>