<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Here you would typically save to database
        // For now, we'll just redirect back with a success message
        header('Location: /index.php?subscribed=1');
        exit;
    } else {
        header('Location: /index.php?error=invalid_email');
        exit;
    }
} else {
    header('Location: /index.php');
    exit;
}
?> 