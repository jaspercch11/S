<?php
session_start();
include 'db_connection.php';

// Set header for JSON response
header('Content-Type: application/json');

// Security: Only admins can access this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get and sanitize input data
$fullname = htmlspecialchars(trim($_POST['fullname']));
$username = htmlspecialchars(trim($_POST['username']));
$password = $_POST['password'];

// Validate inputs
if (empty($fullname) || empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'student';

// Check if username already exists
$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already taken!']);
    $check->close();
    $conn->close();
    exit();
}

$check->close();

// Insert new student
$stmt = $conn->prepare("INSERT INTO users (username, password, role, fullname) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $hashed_password, $role, $fullname);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Student account created successfully!',
        'student_id' => $stmt->insert_id,
        'fullname' => $fullname,
        'username' => $username
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error creating account: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>