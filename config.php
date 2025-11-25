<?php
// Start session only if it hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    // Session configuration
    ini_set('session.cookie_lifetime', 0);
    ini_set('session.gc_maxlifetime', 1800);
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);

    // Enable secure cookies if using HTTPS
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    
    session_start();
}

define('BASE_URL', 'http://localhost/community-connect/public_html');

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Development vs Production settings
if ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_NAME'] == '127.0.0.1') {
    // Development settings
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'community_connect_db';
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    // Production settings
    $host = 'localhost';
    $user = 'your_secure_db_user';
    $password = 'your_strong_password';
    $database = 'community_connect_db';
    error_reporting(0);
    ini_set('display_errors', 0);
}

// MySQLi connection
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die('Connection failed. Please try again later.');
}

// PDO connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("PDO Connection failed: " . $e->getMessage());
    die('Database connection failed. Please try again later.');
}

// ========== FUNCTION DEFINITIONS ==========

// Function to sanitize input data
function sanitize_input($data) {
    global $conn;
    if ($data === null) return '';
    return mysqli_real_escape_string($conn, trim($data));
}

// Check password strength
function is_strong_password($password) {
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password);
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Check if user has specific role
function has_role($role) {
    return is_logged_in() && $_SESSION['user_role'] === $role;
}

// Check if user is admin
function is_admin() {
    return has_role('admin');
}

// Check if user is employer
function is_employer() {
    return has_role('employer');
}

// Check if user is jobseeker
function is_jobseeker() {
    return has_role('jobseeker');
}

// Check if user is active (not banned)
function is_active_user() {
    return is_logged_in() && (!isset($_SESSION['status']) || $_SESSION['status'] === 'active');
}

// Redirect if not admin
function require_admin() {
    require_login();
    if (!is_admin()) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Admin access required.'
        ];
        header('Location: login.php');
        exit();
    }
}

// Redirect if not employer
function require_employer() {
    require_login();
    if (!is_employer()) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Employer access required.'
        ];
        header('Location: login.php');
        exit();
    }
}

// Redirect if not jobseeker
function require_jobseeker() {
    require_login();
    if (!is_jobseeker()) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Job seeker access required.'
        ];
        header('Location: login.php');
        exit();
    }
}

// Generate random token for password reset
function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

// Rate limiting check
function check_rate_limit($ip, $max_attempts = 5, $timeframe = 900) {
    global $conn;
    
    // Clean old attempts
    $conn->query("DELETE FROM login_attempts WHERE attempt_time < DATE_SUB(NOW(), INTERVAL $timeframe SECOND)");
    
    $stmt = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempt_time > DATE_SUB(NOW(), INTERVAL $timeframe SECOND)");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    $stmt->bind_result($attempts);
    $stmt->fetch();
    $stmt->close();
    
    return $attempts < $max_attempts;
}

// Record login attempt
function record_login_attempt($ip) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO login_attempts (ip) VALUES (?)");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    $stmt->close();
}

// Get user by email and role (USING USERS TABLE)
function get_user_by_email_and_role($email, $role) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ? AND status = 'active'");
        $stmt->execute([$email, $role]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Database error in get_user_by_email_and_role: " . $e->getMessage());
        return null;
    }
}

// Create user session (USING USERS TABLE)
function create_user_session($user, $role) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['status'] = $user['status'];
    $_SESSION['profile_completed'] = $user['profile_completed'];
    
    // Backward compatibility with old session variables
    $_SESSION['name'] = $user['name'];
}

// Check if email exists
function email_exists($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    } catch (PDOException $e) {
        error_log("Database error in email_exists: " . $e->getMessage());
        return false;
    }
}

// Get user by email and role (for users table system)

// Get user by email and role from users table (for login)
function get_user_by_email_role_old($email, $role) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, name, surname, email, password, role, status, profile_completed FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

// Create user session (for users table system)
function create_user_session_old($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_surname'] = $user['surname'] ?? '';
    $_SESSION['status'] = $user['status'];
    $_SESSION['profile_completed'] = $user['profile_completed'];
    
    // Backward compatibility
    $_SESSION['name'] = $user['name'];
    
    // Set company name for employers
    if ($user['role'] === 'employer' && isset($user['company_name'])) {
        $_SESSION['company_name'] = $user['company_name'];
    }
}

// Check if user has completed profile
function is_profile_completed() {
    return is_logged_in() && (!empty($_SESSION['profile_completed']) || $_SESSION['profile_completed'] == 1);
}

// Add these functions to config.php

// Get extended user data based on role
function get_extended_user_data($user_id, $role) {
    global $pdo;
    
    try {
        if ($role === 'jobseeker') {
            $stmt = $pdo->prepare("
                SELECT u.*, j.resume, j.skills, j.experience, j.education, j.qualifications, 
                       j.employment_status, j.location, j.gender, j.age, j.portfolio_url, j.linkedin_url
                FROM users u 
                LEFT JOIN jobseekers j ON u.email = j.email 
                WHERE u.id = ?
            ");
        } elseif ($role === 'employer') {
            $stmt = $pdo->prepare("
                SELECT u.*, e.company_name, e.contact_person, e.company_description, e.industry, 
                       e.website, e.location, e.company_size
                FROM users u 
                LEFT JOIN employers e ON u.email = e.email 
                WHERE u.id = ?
            ");
        } elseif ($role === 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        }
        
        $stmt->execute([$user_id]);
        return $stmt->fetch();
        
    } catch (PDOException $e) {
        error_log("Error getting extended user data: " . $e->getMessage());
        return null;
    }
}

// Update extended user data
function update_extended_user_data($user_id, $role, $data) {
    global $pdo;
    
    try {
        $user_email = $_SESSION['user_email'];
        
        if ($role === 'jobseeker') {
            $stmt = $pdo->prepare("
                INSERT INTO jobseekers (name, surname, email, phone, location, gender, age, qualifications, skills, experience, education, employment_status, portfolio_url, linkedin_url)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                name = VALUES(name), surname = VALUES(surname), phone = VALUES(phone), location = VALUES(location),
                gender = VALUES(gender), age = VALUES(age), qualifications = VALUES(qualifications), skills = VALUES(skills),
                experience = VALUES(experience), education = VALUES(education), employment_status = VALUES(employment_status),
                portfolio_url = VALUES(portfolio_url), linkedin_url = VALUES(linkedin_url)
            ");
            
            $stmt->execute([
                $data['name'], $data['surname'], $user_email, $data['phone'], $data['location'], 
                $data['gender'], $data['age'], $data['qualifications'], $data['skills'], 
                $data['experience'], $data['education'], $data['employment_status'],
                $data['portfolio_url'], $data['linkedin_url']
            ]);
            
        } elseif ($role === 'employer') {
            $stmt = $pdo->prepare("
                INSERT INTO employers (company_name, email, contact_person, surname, phone, location, company_description, industry, website, company_size)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                company_name = VALUES(company_name), contact_person = VALUES(contact_person), 
                surname = VALUES(surname), phone = VALUES(phone), location = VALUES(location),
                company_description = VALUES(company_description), industry = VALUES(industry),
                website = VALUES(website), company_size = VALUES(company_size)
            ");
            
            $stmt->execute([
                $data['company_name'], $user_email, $data['contact_person'], $data['surname'],
                $data['phone'], $data['location'], $data['company_description'], $data['industry'],
                $data['website'], $data['company_size']
            ]);
        }
        
        return true;
    } catch (PDOException $e) {
        error_log("Error updating extended user data: " . $e->getMessage());
        return false;
    }
}
// Check if extended profile exists
function has_extended_profile($email, $role) {
    global $pdo;
    
    try {
        if ($role === 'jobseeker') {
            $stmt = $pdo->prepare("SELECT id FROM jobseekers WHERE email = ?");
        } elseif ($role === 'employer') {
            $stmt = $pdo->prepare("SELECT id FROM employers WHERE email = ?");
        } else {
            return true; // Admins don't have extended profiles
        }
        
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
        
    } catch (PDOException $e) {
        error_log("Error checking extended profile: " . $e->getMessage());
        return false;
    }
}
// In config.php, add this function if not present
function get_base_url() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    return $protocol . '://' . $host . dirname($_SERVER['PHP_SELF']);
}
// Require login function
function require_login() {
    if (!is_logged_in()) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Please login to access this page.'
        ];
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit();
    }
}
?>