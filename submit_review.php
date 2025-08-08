<?php
// Database connection settings
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP password
$dbname = "the foundation montessori school joska";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values from form
$name = $_POST['reviewer_name'] ?? '';
$message = $_POST['review_message'] ?? '';
$date = date('Y-m-d H:i:s');

// Basic validation
if (!$name || !$message) {
    die("Please fill in all fields.");
}

// Use correct column names here
$sql = "INSERT INTO `send_review` (`date_time`, `reviewer_name`, `review_message`) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $date, $name, $message);

// Execute and show success or error
if ($stmt->execute()) {
    echo "✅ Review submitted successfully.";
} else {
    echo "❌ Error submitting review: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
