<?php
// Set response type to JSON
header("Content-Type: application/json");

// Database connection settings
$host = "localhost";
$db_user = "root";
$db_pass = ""; // Your password if any
$db_name = "the foundation montessori school joska";

// Connect to database
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit;
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input));
}

// Get and sanitize form data
$fullName    = sanitize($_POST['fullName'] ?? '');
$gradeForm   = sanitize($_POST['gradeForm'] ?? '');
$school      = sanitize($_POST['school'] ?? '');
$subjects    = sanitize($_POST['subjects'] ?? '');
$parentName  = sanitize($_POST['parentName'] ?? '');
$contact     = sanitize($_POST['contact'] ?? '');
$email       = sanitize($_POST['email'] ?? '');

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email format."
    ]);
    exit;
}

// Insert data into table (make sure your table name and columns are correct)
$sql = "INSERT INTO registerion_from (full_Name, grade_Form, school, subjects, parent_Name, contact, email)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Error preparing query: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("sssssss", $fullName, $gradeForm, $school, $subjects, $parentName, $contact, $email);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Registration successful."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error saving data: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
