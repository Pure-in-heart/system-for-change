<?php
session_start();
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Get user data with extended information
$user = get_extended_user_data($user_id, $user_role);

if (!$user) {
    $_SESSION['alerts'][] = [
        'type' => 'error',
        'message' => 'User data not found.'
    ];
    header('Location: index.php');
    exit();
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $surname = sanitize_input($_POST['surname']);
    $phone = sanitize_input($_POST['phone']);
    
    try {
        // Update users table (basic info)
        $stmt = $pdo->prepare("UPDATE users SET name = ?, surname = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $surname, $phone, $user_id]);
        
        // Prepare extended data based on role
        $extended_data = [
            'name' => $name,
            'surname' => $surname,
            'phone' => $phone
        ];
        
        if ($user_role === 'jobseeker') {
            $extended_data['location'] = sanitize_input($_POST['location']);
            $extended_data['gender'] = sanitize_input($_POST['gender']);
            $extended_data['age'] = intval($_POST['age']);
            $extended_data['qualifications'] = sanitize_input($_POST['qualifications']);
            $extended_data['skills'] = sanitize_input($_POST['skills']);
            $extended_data['experience'] = sanitize_input($_POST['experience']);
            $extended_data['education'] = sanitize_input($_POST['education']);
            $extended_data['employment_status'] = sanitize_input($_POST['employment_status']);
            $extended_data['portfolio_url'] = sanitize_input($_POST['portfolio_url']);
            $extended_data['linkedin_url'] = sanitize_input($_POST['linkedin_url']);
        } elseif ($user_role === 'employer') {
            $extended_data['company_name'] = sanitize_input($_POST['company_name']);
            $extended_data['contact_person'] = sanitize_input($_POST['contact_person']);
            $extended_data['location'] = sanitize_input($_POST['location']);
            $extended_data['company_description'] = sanitize_input($_POST['company_description']);
            $extended_data['industry'] = sanitize_input($_POST['industry']);
            $extended_data['website'] = sanitize_input($_POST['website']);
            $extended_data['company_size'] = sanitize_input($_POST['company_size']);
        }
        
        // Update extended data in role-specific table
        if (update_extended_user_data($user_id, $user_role, $extended_data)) {
            $_SESSION['user_name'] = $name;
            if ($user_role === 'employer') {
                $_SESSION['company_name'] = $extended_data['company_name'];
            }
            
            $_SESSION['alerts'][] = [
                'type' => 'success',
                'message' => 'Profile updated successfully!'
            ];
            header('Location: profile.php');
            exit();
        } else {
            throw new Exception('Failed to update extended profile data.');
        }
        
    } catch (Exception $e) {
        $error = "Database error: " . $e->getMessage();
    }
    
    // Refresh user data after update
    $user = get_extended_user_data($user_id, $user_role);
}

$page_title = "My Profile";
require_once 'header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>My Profile</h1>
        <p>Manage your personal information</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <div class="profile-content">
        <div class="profile-form">
            <form method="POST">
                <div class="form-grid">
                    <!-- Basic Information (Common to all roles) -->
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="surname" value="<?= htmlspecialchars($user['surname'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        <small style="color: #666;">Email cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                    </div>
                    
                    <!-- Job Seeker Specific Fields -->
                    <?php if ($user_role === 'jobseeker'): ?>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" value="<?= htmlspecialchars($user['location'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">Select Gender</option>
                            <option value="male" <?= ($user['gender'] ?? '') == 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= ($user['gender'] ?? '') == 'female' ? 'selected' : '' ?>>Female</option>
                            <option value="other" <?= ($user['gender'] ?? '') == 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" min="18" max="100" value="<?= htmlspecialchars($user['age'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Qualifications</label>
                        <textarea name="qualifications" placeholder="List your educational qualifications"><?= htmlspecialchars($user['qualifications'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Skills</label>
                        <textarea name="skills" placeholder="List your skills (comma separated)"><?= htmlspecialchars($user['skills'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Work Experience</label>
                        <textarea name="experience" placeholder="Describe your work experience"><?= htmlspecialchars($user['experience'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Education</label>
                        <textarea name="education" placeholder="List your educational background"><?= htmlspecialchars($user['education'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Employment Status</label>
                        <select name="employment_status">
                            <option value="">Select Status</option>
                            <option value="employed" <?= ($user['employment_status'] ?? '') == 'employed' ? 'selected' : '' ?>>Employed</option>
                            <option value="unemployed" <?= ($user['employment_status'] ?? '') == 'unemployed' ? 'selected' : '' ?>>Unemployed</option>
                            <option value="student" <?= ($user['employment_status'] ?? '') == 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="seeking" <?= ($user['employment_status'] ?? '') == 'seeking' ? 'selected' : '' ?>>Seeking Opportunity</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Portfolio URL</label>
                        <input type="url" name="portfolio_url" value="<?= htmlspecialchars($user['portfolio_url'] ?? '') ?>" placeholder="https://">
                    </div>
                    
                    <div class="form-group">
                        <label>LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="<?= htmlspecialchars($user['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/">
                    </div>
                    <?php endif; ?>
                    
                    <!-- Employer Specific Fields -->
                    <?php if ($user_role === 'employer'): ?>
                    <div class="form-group full-width">
                        <label>Company Name *</label>
                        <input type="text" name="company_name" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Contact Person *</label>
                        <input type="text" name="contact_person" value="<?= htmlspecialchars($user['contact_person'] ?? $user['name']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" value="<?= htmlspecialchars($user['location'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Industry</label>
                        <input type="text" name="industry" value="<?= htmlspecialchars($user['industry'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Website</label>
                        <input type="url" name="website" value="<?= htmlspecialchars($user['website'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Company Size</label>
                        <select name="company_size">
                            <option value="">Select Size</option>
                            <option value="1-10" <?= ($user['company_size'] ?? '') == '1-10' ? 'selected' : '' ?>>1-10 employees</option>
                            <option value="11-50" <?= ($user['company_size'] ?? '') == '11-50' ? 'selected' : '' ?>>11-50 employees</option>
                            <option value="51-200" <?= ($user['company_size'] ?? '') == '51-200' ? 'selected' : '' ?>>51-200 employees</option>
                            <option value="201-500" <?= ($user['company_size'] ?? '') == '201-500' ? 'selected' : '' ?>>201-500 employees</option>
                            <option value="500+" <?= ($user['company_size'] ?? '') == '500+' ? 'selected' : '' ?>>500+ employees</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Company Description</label>
                        <textarea name="company_description"><?= htmlspecialchars($user['company_description'] ?? '') ?></textarea>
                    </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
        </div>
        
        <div class="profile-sidebar">
            <div class="profile-card">
                <div class="avatar-large">
                    <?= strtoupper(($user['name'] ?? 'U')[0]) ?>
                </div>
                <h3><?= htmlspecialchars($user['name'] . ' ' . $user['surname']) ?></h3>
                <p class="role-badge role-<?= $user_role ?>"><?= ucfirst($user_role) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone'] ?? 'Not set') ?></p>
                <p><strong>Member since:</strong> <?= date('M j, Y', strtotime($user['created_at'])) ?></p>
                
                <?php if ($user_role === 'employer' && !empty($user['company_name'])): ?>
                <p><strong>Company:</strong> <?= htmlspecialchars($user['company_name']) ?></p>
                <?php endif; ?>
                
                <?php if ($user_role === 'jobseeker' && !empty($user['location'])): ?>
                <p><strong>Location:</strong> <?= htmlspecialchars($user['location']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.profile-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.profile-form {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.profile-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.profile-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
}

.avatar-large {
    width: 80px;
    height: 80px;
    background: #3498db;
    border-radius: 50%;
    line-height: 80px;
    text-align: center;
    font-size: 2rem;
    color: white;
    font-weight: 600;
    margin: 0 auto 1rem auto;
}

.profile-card h3 {
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.profile-card p {
    margin: 0.5rem 0;
    color: #7f8c8d;
}

.alert {
    padding: 1rem;
    border-radius: 5px;
    margin-bottom: 1rem;
}

.alert-error {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 2rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #2c3e50;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.btn-primary {
    background: #3498db;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-primary:hover {
    background: #2980b9;
}
</style>

<?php require_once 'footer.php'; ?>