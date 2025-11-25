<?php
$news = $conn->query("
    SELECT n.*, u.name as author_name 
    FROM news n 
    LEFT JOIN users u ON n.author_id = u.id 
    WHERE n.status = 'active' 
    ORDER BY n.created_at DESC
");
?>

<section class="page-header">
    <div class="container">
        <h1>Latest News</h1>
        <p>Stay updated with community news and announcements</p>
    </div>
</section>

<section class="news-section">
    <div class="container">
        <div class="news-grid">
            <?php while ($article = $news->fetch_assoc()): ?>
            <div class="news-card">
                <?php if (!empty($article['image_url'])): ?>
                <div class="news-image">
                    <img src="assets/images/<?= htmlspecialchars($article['image_url']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
                </div>
                <?php endif; ?>
                <div class="news-content">
                    <h3><?= htmlspecialchars($article['title']) ?></h3>
                    <p class="news-date">
                        Posted by <?= htmlspecialchars($article['author_name']) ?> on 
                        <?= date('F j, Y', strtotime($article['created_at'])) ?>
                    </p>
                    <div class="news-excerpt">
                        <?= nl2br(htmlspecialchars(substr($article['content'], 0, 200))) ?>...
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            
            <?php if ($news->num_rows == 0): ?>
            <div class="empty-state">
                <i class='bx bx-news'></i>
                <h3>No News Articles</h3>
                <p>Check back later for community news and updates.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.news-section {
    padding: 2rem 0;
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.news-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.news-image {
    height: 200px;
    background: #ddd;
    overflow: hidden;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.news-content {
    padding: 1.5rem;
}

.news-content h3 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.news-date {
    color: var(--secondary);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.news-excerpt {
    line-height: 1.6;
    color: var(--secondary);
}
</style>