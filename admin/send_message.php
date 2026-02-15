<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli('localhost', 'root', '', 'hafna_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Check message
if (!isset($_POST['message']) || empty(trim($_POST['message']))) {
    $redirect = $_POST['redirect'] ?? 'dashboard.php';
    header("Location: $redirect?message_sent=" . urlencode("Message cannot be empty."));
    exit;
}

$message = trim($_POST['message']);
$subject = $_POST['subject'] ?? "Hafna Foundation Notification";
$headers = "From: no-reply@hafnafoundation.org\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Determine recipient type
$recipientType = $_POST['recipient_type'] ?? 'custom'; // custom = manual email(s)
$emails = [];

// If sending to all in a table
if (isset($_POST['all']) && $_POST['all'] == "1" && isset($_POST['table'])) {
    $table = $conn->real_escape_string($_POST['table']);
    $result = $conn->query("SELECT email FROM $table");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $emails[] = $row['email'];
        }
    }
}
// If sending to a single email
elseif (isset($_POST['email']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $emails[] = $_POST['email'];
}
// If sending to multiple custom emails
elseif (isset($_POST['emails'])) {
    $customEmails = explode(',', $_POST['emails']); // comma-separated
    foreach ($customEmails as $e) {
        $e = trim($e);
        if (filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $emails[] = $e;
        }
    }
}

$count = 0;
foreach ($emails as $email) {
    if (mail($email, $subject, $message, $headers)) {
        $count++;
    }
}

$msg = "$count email(s) sent successfully!";

// Redirect back
$redirect = $_POST['redirect'] ?? 'dashboard.php';
header("Location: $redirect?message_sent=" . urlencode($msg));
exit;
