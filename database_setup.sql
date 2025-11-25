-- Create database
CREATE DATABASE IF NOT EXISTS community_connect_db;
USE community_connect_db;

-- Users table with enhanced fields
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('jobseeker', 'employer', 'admin') DEFAULT 'jobseeker',
    status ENUM('active', 'banned') DEFAULT 'active',
    location VARCHAR(100),
    gender ENUM('male', 'female', 'other'),
    age INT,
    qualifications TEXT,
    skills TEXT,
    employment_status ENUM('employed', 'unemployed', 'student', 'seeking'),
    company_name VARCHAR(255),
    phone VARCHAR(20),
    profile_completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Password reset tokens
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- News table
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255),
    author_id INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Jobs table with expiration
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    requirements TEXT NOT NULL,
    salary_range VARCHAR(100),
    contact_email VARCHAR(100) NOT NULL,
    posted_by INT,
    application_deadline DATETIME NOT NULL,
    status ENUM('active', 'expired', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Job applications table
CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    jobseeker_id INT,
    cover_letter TEXT,
    status ENUM('pending', 'reviewed', 'accepted', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (jobseeker_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    location VARCHAR(100),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    responded_by INT NULL,
    response TEXT NULL,
    responded_at TIMESTAMP NULL,
    status ENUM('pending', 'responded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (responded_by) REFERENCES users(id)
);

-- Site content table
CREATE TABLE IF NOT EXISTS site_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_type ENUM('about', 'contact') NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- Reports table
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('users', 'jobs', 'applications', 'contacts') NOT NULL,
    data JSON NOT NULL,
    generated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generated_by) REFERENCES users(id)
);

-- Login attempts table for rate limiting
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jobseekers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    resume TEXT,
    skills TEXT,
    experience TEXT,
    education TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE employers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    company_description TEXT,
    industry VARCHAR(100),
    website VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin account
INSERT INTO users (name, surname, email, password, role, status, profile_completed) VALUES 
('System Admin', 'Account', 'admin@community.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', TRUE);

-- Insert sample about and contact content
INSERT INTO site_content (page_type, title, content) VALUES 
('about', 'About Community Connect', '<h2>Welcome to Community Connect</h2><p>We are a platform dedicated to connecting job seekers with employers in our local community. Our mission is to bridge the gap between talent and opportunity.</p><p>Whether you''re looking for your next career move or seeking qualified candidates for your organization, Community Connect provides the tools and resources you need.</p>'),
('contact', 'Contact Information', '<h2>Get In Touch</h2><p>We''re here to help you with any questions or concerns. Reach out to us through the following channels:</p><p><strong>Email:</strong> info@communityconnect.org.za<br><strong>Phone:</strong> +27 (47) 123-4567<br><strong>Address:</strong> 123 Main Street, Mthatha, Eastern Cape</p>');

-- Insert sample news
INSERT INTO news (title, content, image_url, author_id) VALUES 
('Welcome to Community Connect', 'We are excited to launch our new platform connecting communities together. This platform aims to bring job seekers and employers closer than ever before.', 'news1.jpg', 1),
('Job Fair 2024', 'Join us for the annual community job fair happening next month. Meet local employers and explore career opportunities in our region.', 'news2.jpg', 1);

-- Insert sample jobs
INSERT INTO jobs (title, company, location, description, requirements, salary_range, contact_email, posted_by, application_deadline) VALUES 
('Web Developer', 'Tech Solutions Inc', 'Mthatha, Eastern Cape', 'We are looking for a skilled web developer to join our Mthatha team. This position requires on-site work at our Mthatha Central office.', 'PHP, MySQL, JavaScript, HTML/CSS, 2+ years experience', 'R50k-R70k', 'careers@communityconnect.org.za', 1, DATE_ADD(NOW(), INTERVAL 30 DAY)),
('Community Manager', 'Local Community Org', 'Mthatha, Eastern Cape', 'Manage community engagement and outreach programs in the Mthatha region.', 'Communication skills, Community experience, Local knowledge', 'R40k-R55k', 'hr@communityconnect.org.za', 1, DATE_ADD(NOW(), INTERVAL 45 DAY));
