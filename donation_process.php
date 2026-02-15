<?php
// 1. Connect to MySQL
$host = "localhost";         //  DB host
$user = "root";              // DB username
$password = "";              //  DB password
$dbname = "hafna_db"; //  DB name

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Get form data and sanitize
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$donation_text = $conn->real_escape_string($_POST['donation_text']);

// 3. Insert into database
$sql = "INSERT INTO donations (name, email, phone, donation_text) 
        VALUES ('$name', '$email', '$phone', '$donation_text')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Thank you for your donation!'); window.location.href='donation.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// 4. Close connection
$conn->close();
?>
