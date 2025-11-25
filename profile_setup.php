<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || is_admin() || is_profile_completed()) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $extended_data = [
            'name' => $_SESSION['user_name'],
            'surname' => $_SESSION['user_surname'] ?? '',
            'phone' => sanitize_input($_POST['phone'])
        ];
        
        if ($user_role === 'jobseeker') {
            $extended_data['location'] = sanitize_input($_POST['location']);
            $extended_data['gender'] = sanitize_input($_POST['gender']);
            $extended_data['age'] = intval($_POST['age']);
            $extended_data['qualifications'] = sanitize_input($_POST['qualifications']);
            $extended_data['skills'] = sanitize_input($_POST['skills']);
            $extended_data['employment_status'] = sanitize_input($_POST['employment_status']);
        } elseif ($user_role === 'employer') {
            $extended_data['company_name'] = sanitize_input($_POST['company_name']);
            $extended_data['contact_person'] = $_SESSION['user_name'];
            $extended_data['location'] = sanitize_input($_POST['location']);
        }
        
        // Update phone in users table
        $stmt = $pdo->prepare("UPDATE users SET phone = ?, profile_completed = TRUE WHERE id = ?");
        $stmt->execute([$extended_data['phone'], $user_id]);
        
        // Update extended data in role-specific table
        if (update_extended_user_data($user_id, $user_role, $extended_data)) {
            $_SESSION['profile_completed'] = true;
            $_SESSION['alerts'][] = [
                'type' => 'success',
                'message' => 'Profile completed successfully!'
            ];
            header('Location: index.php');
            exit();
        } else {
            throw new Exception('Failed to save extended profile data.');
        }
        
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$page_title = "Complete Your Profile";
require_once 'header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Complete Your Profile</h1>
        <p>Please provide your information to get started</p>
    </div>

    <section class="profile-setup">
        <div class="setup-form">
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" name="location" required>
                    </div>
                    
                    <?php if ($user_role === 'jobseeker'): ?>
                    <div class="form-group">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Age *</label>
                        <input type="number" name="age" min="18" max="100" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Qualifications *</label>
                        <textarea name="qualifications" placeholder="List your educational qualifications..." required></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Skills *</label>
                        <textarea name="skills" placeholder="List your skills (comma separated)..." required></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Employment Status *</label>
                        <select name="employment_status" required>
                            <option value="">Select Status</option>
                            <option value="employed">Employed</option>
                            <option value="unemployed">Unemployed</option>
                            <option value="student">Student</option>
                            <option value="seeking">Seeking Opportunity</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($user_role === 'employer'): ?>
                    <div class="form-group full-width">
                        <label>Company Name *</label>
                        <input type="text" name="company_name" required>
                    </div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn-primary">Complete Profile</button>
            </form>
        </div>
    </section>
</div>

<style>
.profile-setup {
    padding: 2rem 0;
}

.setup-form {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
    color: var(--dark);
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

.alert-error {
    background: #fee2e2;
    color: #dc2626;
    padding: 1rem;
    border-radius: 5px;
    margin-bottom: 1rem;
    border: 1px solid #fecaca;
}
</style>

<?php require_once 'footer.php'; ?>