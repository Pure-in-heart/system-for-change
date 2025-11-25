<?php
session_start();
require_once 'config.php';

// Require login to submit contact form
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone'] ?? '');
    $location = sanitize_input($_POST['location'] ?? '');
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Please provide a valid email address.'
        ];
        header('Location: index.php?page=contact');
        exit();
    }

    // Insert into database with new fields
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, location, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $phone, $location, $subject, $message);
    
    if ($stmt->execute()) {
        $_SESSION['alerts'][] = [
            'type' => 'success',
            'message' => 'Thank you for your message! Our Mthatha team will get back to you within 2 business days.'
        ];
    } else {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Sorry, there was an error sending your message. Please try again or call our Mthatha office directly at +27 (47) 123-4567.'
        ];
    }
    $stmt->close();
}

header('Location: index.php?page=contact');
exit();
?>