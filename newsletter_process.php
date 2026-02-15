<?php
// newsletter_process.php

// Database configuration
$host = 'localhost';
$db   = 'hafna_db';
$user = 'root';        // your DB username
$pass = '';            // your DB password
$charset = 'utf8mb4';

// Set up PDO connection
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database connection failed: " . $e->getMessage();
    exit;
}

// Check if email is sent via POST
if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    // Basic email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Invalid email address.";
        exit;
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        http_response_code(409); // Conflict
        echo "Email already subscribed.";
        exit;
    }

    // Insert email into database
    $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
    if ($stmt->execute([$email])) {
        echo "Success";
    } else {
        http_response_code(500);
        echo "Could not save email. Please try again.";
    }
} else {
    http_response_code(400);
    echo "No email provided.";
}
?>
