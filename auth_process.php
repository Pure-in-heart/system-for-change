<?php
session_start();
require_once 'config.php';

function email_exists_in_role_tables($email) {
    global $conn;
    
    // Check in the main users table
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return true;
    }
    $stmt->close();
    
    // Check in jobseekers table
    $stmt = $conn->prepare("SELECT email FROM jobseekers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return true;
    }
    $stmt->close();
    
    // Check in employers table
    $stmt = $conn->prepare("SELECT email FROM employers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return true;
    }
    $stmt->close();
    
    // Check in admins table
    $stmt = $conn->prepare("SELECT email FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return true;
    }
    $stmt->close();
    
    return false;
}

// Registration handling
if (isset($_POST['register_btn'])) {
    $name = sanitize_input($_POST['name']);
    $surname = sanitize_input($_POST['surname']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $role = sanitize_input($_POST['role']);


    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists in role tables
    if (email_exists_in_role_tables($email)) {
        $_SESSION['alerts'][] = [
            'type' => 'error', 
            'message' => 'Email is already registered!'
        ];
        $_SESSION['active_form'] = 'register';
    } else {
        // Insert into the main users table
        $stmt = $conn->prepare("INSERT INTO users (name, surname, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $surname, $email, $hashed_password, $role);
        $stmt->execute();
        $stmt->close();
        
        // Also insert into role-specific tables
        if ($role === 'jobseeker') {
            $stmt = $conn->prepare("INSERT INTO jobseekers (name, email, password) VALUES (?, ?, ?)");
            $full_name = $name . ' ' . $surname;
            $stmt->bind_param("sss", $full_name, $email, $hashed_password);
            $stmt->execute();
            $stmt->close();
        } elseif ($role === 'employer') {
            $stmt = $conn->prepare("INSERT INTO employers (company_name, email, password, contact_person) VALUES (?, ?, ?, ?)");
            $contact_person = $name . ' ' . $surname;
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $contact_person);
            $stmt->execute();
            $stmt->close();
        } elseif ($role === 'admin') {
            $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
            $full_name = $name . ' ' . $surname;
            $stmt->bind_param("sss", $full_name, $email, $hashed_password);
            $stmt->execute();
            $stmt->close();
        }
        
        $_SESSION['alerts'][] = [
            'type' => 'success',
            'message' => 'Registration successful! Please login.'
        ];
        $_SESSION['active_form'] = 'login';
    }
    
    header('Location: index.php');
    exit();
}

// Login handling
if (isset($_POST['login_btn'])) {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $role = sanitize_input($_POST['role']);
    $ip = $_SERVER['REMOTE_ADDR'];

    // Use OLD system for login (users table)
    $user = get_user_by_email_role_old($email, $role);
    
    if ($user) {
        if (password_verify($password, $user['password'])) {
            if ($user['status'] === 'banned') {
                $_SESSION['alerts'][] = [
                    'type' => 'error',
                    'message' => 'Your account has been banned. Please contact admin.'
                ];
                $_SESSION['active_form'] = 'login';
            } else {
                create_user_session_old($user);
                
                $_SESSION['alerts'][] = [
                    'type' => 'success', 
                    'message' => 'Login successful! Welcome ' . $user['name']
                ];
                
                // Clear login attempts on successful login
                $conn->query("DELETE FROM login_attempts WHERE ip = '$ip'");
                
                // Redirect to profile setup if not completed
                if (!$user['profile_completed'] && $user['role'] !== 'admin') {
                    $_SESSION['redirect_to_profile'] = true;
                }
                
                unset($_SESSION['active_form']);
            }
        } else {
            // Record failed attempt
            record_login_attempt($ip);
            $_SESSION['alerts'][] = [
                'type' => 'error',
                'message' => 'Incorrect email or password!'
            ];
            $_SESSION['active_form'] = 'login';
        }
    } else {
        // Record failed attempt
        record_login_attempt($ip);
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Incorrect email, password, or role selection!'
        ];
        $_SESSION['active_form'] = 'login';
    }
    
    header('Location: index.php');
    exit();
}

// Password Recovery Request (using old system)
if (isset($_POST['forgot_password_btn'])) {
    $email = sanitize_input($_POST['email']);
    $role = sanitize_input($_POST['role']);
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $token = generate_token();
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Delete any existing tokens
        $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $delete_stmt->bind_param("s", $email);
        $delete_stmt->execute();
        $delete_stmt->close();
        
        // Insert new token
        $insert_stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $email, $token, $expires);
        
        if ($insert_stmt->execute()) {
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
            $_SESSION['alerts'][] = [
                'type' => 'success',
                'message' => 'Password reset link: <a href="' . $reset_link . '">Click here to reset password</a> (This would be emailed in production)'
            ];
        }
        $insert_stmt->close();
    } else {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'No account found with that email and role combination.'
        ];
    }
    $stmt->close();
    header('Location: index.php');
    exit();
}

// Password Reset (using old system)
if (isset($_POST['reset_password_btn'])) {
    $token = sanitize_input($_POST['token']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Passwords do not match!'
        ];
        header('Location: reset_password.php?token=' . $token);
        exit();
    }
    
    if (!is_strong_password($password)) {
        $_SESSION['alerts'][] = [
            'type' => 'error', 
            'message' => 'Password must be at least 8 characters with uppercase, lowercase, number and special character!'
        ];
        header('Location: reset_password.php?token=' . $token);
        exit();
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if token is valid
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW() AND used = FALSE");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($email);
        $stmt->fetch();
        
        // Update password in users table
        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update_stmt->bind_param("ss", $hashed_password, $email);
        
        if ($update_stmt->execute()) {
            // Mark token as used
            $mark_used = $conn->prepare("UPDATE password_resets SET used = TRUE WHERE token = ?");
            $mark_used->bind_param("s", $token);
            $mark_used->execute();
            $mark_used->close();
            
            $_SESSION['alerts'][] = [
                'type' => 'success',
                'message' => 'Password reset successful! Please login with your new password.'
            ];
        }
        $update_stmt->close();
    } else {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Invalid or expired reset token.'
        ];
    }
    $stmt->close();
    header('Location: index.php');
    exit();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    session_start();
    
    $_SESSION['alerts'][] = [
        'type' => 'success',
        'message' => 'You have been logged out successfully.'
    ];
    
    header('Location: index.php');
    exit();
}
?>