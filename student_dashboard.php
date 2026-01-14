<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT subject, grade FROM grades WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

// Calculate GPA
$total_grade = 0;
$count = 0;
$grades_array = [];
while($row = $result->fetch_assoc()) {
    $grades_array[] = $row;
    $total_grade += $row['grade'];
    $count++;
}
$gpa = $count > 0 ? number_format($total_grade / $count, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Academic Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 40px;
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1.2rem 0;
        }
        
        .navbar-brand-custom {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand-custom i {
            font-size: 2rem;
            color: #667eea;
            -webkit-text-fill-color: initial;
        }
        
        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 10px 20px;
            border-radius: 30px;
            color: white;
            font-weight: 600;
        }
        
        .student-info i {
            font-size: 1.4rem;
        }
        
        .btn-logout {
            background: rgba(102, 126, 234, 0.1);
            border: 2px solid #667eea;
            color: #667eea;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        .main-container {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header-section {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .header-section p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.6s ease-out;
            transition: all 0.3s ease;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card.gpa i {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-card.subjects i {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-card.performance i {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-top: 5px;
        }
        
        .grades-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
        }
        
        .grades-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
        }
        
        .grades-header h4 {
            margin: 0;
            font-size: 1.6rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .grades-header h4 i {
            font-size: 1.8rem;
        }
        
        .grades-body {
            padding: 0;
        }
        
        .custom-table {
            margin: 0;
        }
        
        .custom-table thead th {
            background: #f8f9fa;
            font-weight: 700;
            color: #495057;
            padding: 20px 25px;
            border: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .custom-table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .custom-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .custom-table tbody td {
            padding: 22px 25px;
            vertical-align: middle;
            color: #495057;
        }
        
        .subject-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.05rem;
        }
        
        .grade-value {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .badge-status {
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .badge-status i {
            font-size: 1rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }
        
        .empty-state i {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 20px;
            display: block;
        }
        
        .empty-state h5 {
            color: #6c757d;
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .empty-state p {
            color: #adb5bd;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom">
        <div class="container">
            <span class="navbar-brand-custom">
                <i class="bi bi-mortarboard-fill"></i>
                Student Portal
            </span>
            <div class="d-flex align-items-center gap-3">
                <div class="student-info">
                    <i class="bi bi-person-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
                </div>
                <a href="logout.php" class="btn btn-logout btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="header-section">
            <h2>
                <i class="bi bi-graph-up-arrow me-2"></i>
                My Academic Dashboard
            </h2>
            <p>Track your academic progress and performance</p>
        </div>

        <div class="stats-row">
            <div class="stat-card gpa">
                <i class="bi bi-trophy-fill"></i>
                <div class="stat-label">Current GPA</div>
                <div class="stat-value"><?php echo $gpa; ?></div>
            </div>
            <div class="stat-card subjects">
                <i class="bi bi-journal-bookmark-fill"></i>
                <div class="stat-label">Total Subjects</div>
                <div class="stat-value"><?php echo $count; ?></div>
            </div>
            <div class="stat-card performance">
                <i class="bi bi-star-fill"></i>
                <div class="stat-label">Status</div>
                <div class="stat-value" style="font-size: 1.5rem;">
                    <?php 
                    if ($count == 0) {
                        echo "No Data";
                    } elseif ($gpa >= 90) {
                        echo "Excellent";
                    } elseif ($gpa >= 80) {
                        echo "Very Good";
                    } elseif ($gpa >= 70) {
                        echo "Good";
                    } else {
                        echo "Needs Work";
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="grades-card">
            <div class="grades-header">
                <h4>
                    <i class="bi bi-clipboard-data-fill"></i>
                    Academic Record
                </h4>
            </div>
            <div class="grades-body">
                <?php if (count($grades_array) > 0): ?>
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th class="text-center">Grade</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($grades_array as $row): ?>
                            <tr>
                                <td>
                                    <div class="subject-name">
                                        <i class="bi bi-book me-2" style="color: #667eea;"></i>
                                        <?php echo htmlspecialchars($row['subject']); ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="grade-value"><?php echo $row['grade']; ?></span>
                                </td>
                                <td class="text-center">
                                    <?php 
                                    if($row['grade'] >= 70) {
                                        echo "<span class='badge badge-status bg-success'><i class='bi bi-check-circle-fill'></i> Passed</span>";
                                    } elseif ($row['grade'] < 70) {
                                        echo "<span class='badge badge-status bg-danger'><i class='bi bi-x-circle-fill'></i> Failed</span>";
                                    } else {
                                        echo "<span class='badge badge-status bg-secondary'><i class='bi bi-dash-circle-fill'></i> N/A</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h5>No Grades Yet</h5>
                        <p>Your grades will appear here once your teacher posts them.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>