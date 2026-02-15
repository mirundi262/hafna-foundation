<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $program = $_POST['program'];
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $amount  = $_POST['amount'];

    if (empty($program) || empty($name) || empty($email) || empty($phone) || empty($amount)) {
        http_response_code(400);
        echo "All fields are required.";
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO programs_support 
        (program_name, donor_name, donor_email, donor_phone, amount)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("ssssd", $program, $name, $email, $phone, $amount);

    if ($stmt->execute()) {
        echo "success"; // AJAX will handle popup
    } else {
        http_response_code(500);
        echo "Error saving donation.";
    }

    $stmt->close();
    $conn->close();
}
?>
