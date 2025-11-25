<?php
// Fix session warnings - put this at the VERY TOP
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 1800);
session_start();

// Include database configuration
require_once '../config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Use the function from config.php
    $user = get_user_by_email_and_role($email, 'jobseeker');
    
    if ($user && password_verify($password, $user['password'])) {
        // Login successful - create session using our function
        create_user_session($user, 'jobseeker');
        
        // Redirect to jobseeker dashboard
        header('Location: jobseeker-dashboard.php');
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'jobseeker') {
    header('Location: jobseeker-dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Login - Community Connect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <style>
        /* ... keep your existing CSS but remove demo account section ... */
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Community Connect</h1>
            <p>Job Seeker Login</p>
        </div>
        
        <div class="login-form">
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
            
            <div class="back-to-home">
                <a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>