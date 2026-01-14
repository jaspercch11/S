<?php
session_start();
include 'db_connection.php';

// Set header for JSON response
header('Content-Type: application/json');

// Security: Only admins can access this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get student ID from request
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if ($student_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid student ID']);
    exit();
}

// Fetch grades for the student
$stmt = $conn->prepare("SELECT subject, grade FROM grades WHERE student_id = ? ORDER BY subject ASC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$grades = [];
$total_grade = 0;
$count = 0;

while ($row = $result->fetch_assoc()) {
    $grades[] = [
        'subject' => htmlspecialchars($row['subject']),
        'grade' => floatval($row['grade'])
    ];
    $total_grade += $row['grade'];
    $count++;
}

// Calculate statistics
$average = $count > 0 ? number_format($total_grade / $count, 2) : 0;
$status = 'No Data';

if ($count > 0) {
    if ($average >= 90) {
        $status = 'Excellent';
    } elseif ($average >= 80) {
        $status = 'Very Good';
    } elseif ($average >= 70) {
        $status = 'Good';
    } else {
        $status = 'Needs Work';
    }
}

// Return JSON response
echo json_encode([
    'success' => true,
    'grades' => $grades,
    'stats' => [
        'total' => $count,
        'average' => floatval($average),
        'status' => $status
    ]
]);

$stmt->close();
$conn->close();
?>