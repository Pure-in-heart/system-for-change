<?php
session_start();
require_once 'config.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    header('Location: index.php');
    exit();
}

// Check if token is valid
$stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW() AND used = FALSE");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $_SESSION['alerts'][] = [
        'type' => 'error',
        'message' => 'Invalid or expired reset token.'
    ];
    header('Location: index.php');
    exit();
}
$stmt->close();

$page_title = "Reset Password";
require_once 'header.php';
?>

<div class="container">
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-form">
                <h2>Reset Password</h2>
                <form action="auth_process.php" method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    
                    <div class="input-box">
                        <input type="password" name="password" placeholder="New Password" required>
                        <i class='bx bxs-lock'></i>
                    </div>
                    
                    <div class="input-box">
                        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                        <i class='bx bxs-lock'></i>
                    </div>
                    
                    <div class="password-requirements">
                        <small>Password must contain: 8+ characters, uppercase, lowercase, number, special character</small>
                    </div>
                    
                    <button type="submit" name="reset_password_btn" class="btn">Reset Password</button>
                </form>
                
                <p><a href="index.php">Back to Login</a></p>
            </div>
        </div>
    </section>
</div>

<style>
.auth-section {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
}

.auth-container {
    width: 100%;
    max-width: 400px;
}

.auth-form {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.auth-form h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    color: var(--dark);
}

.password-requirements {
    margin: -10px 0 20px 0;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
    font-size: 0.8rem;
    color: #666;
}
</style>

<?php require_once 'footer.php'; ?>