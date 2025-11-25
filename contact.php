<?php
$contact_content = $conn->query("SELECT * FROM site_content WHERE page_type = 'contact'")->fetch_assoc();
?>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch with our team</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <?php if ($contact_content): ?>
                    <?= $contact_content['content'] ?>
                <?php else: ?>
                    <h2>Get In Touch</h2>
                    <p>We're here to help you with any questions or concerns. Reach out to us through the following channels:</p>
                    
                    <div class="contact-item">
                        <i class='bx bx-envelope'></i>
                        <div>
                            <h3>Email</h3>
                            <p>info@communityconnect.org.za</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class='bx bx-phone'></i>
                        <div>
                            <h3>Phone</h3>
                            <p>+27 (47) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class='bx bx-map'></i>
                        <div>
                            <h3>Address</h3>
                            <p>123 Main Street<br>Mthatha, Eastern Cape<br>5100</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class='bx bx-time'></i>
                        <div>
                            <h3>Business Hours</h3>
                            <p>Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 9:00 AM - 1:00 PM<br>Sunday: Closed</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="contact-form">
                <h3>Send us a Message</h3>
                <?php if (is_logged_in()): ?>
                    <form action="contact_process.php" method="POST">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['name'] . ' ' . $_SESSION['surname']) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Your Email *</label>
                            <input type="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone">
                        </div>
                        
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" placeholder="Your city/town">
                        </div>
                        
                        <div class="form-group">
                            <label>Subject *</label>
                            <input type="text" name="subject" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Message *</label>
                            <textarea name="message" rows="6" required placeholder="How can we help you?"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary">Send Message</button>
                    </form>
                <?php else: ?>
                    <div class="auth-required-message">
                        <i class="bx bx-lock-alt"></i>
                        <h4>Login Required</h4>
                        <p>Please login to send us a message.</p>
                        <button class="btn-primary login-btn-modal">Login Now</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.contact-section {
    padding: 2rem 0;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

.contact-info {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.contact-info h2 {
    margin-bottom: 1.5rem;
    color: var(--primary);
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #eee;
}

.contact-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.contact-item i {
    font-size: 1.5rem;
    color: var(--primary);
    margin-top: 0.25rem;
}

.contact-item h3 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.contact-form {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.contact-form h3 {
    margin-bottom: 1.5rem;
    color: var(--dark);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--dark);
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.auth-required-message {
    text-align: center;
    padding: 2rem;
}

.auth-required-message i {
    font-size: 3rem;
    color: #6b7280;
    margin-bottom: 1rem;
}

.auth-required-message h4 {
    margin-bottom: 1rem;
    color: var(--dark);
}

@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }
}
</style>