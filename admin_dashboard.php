<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_student_id = $_POST['student_id']; 
    $subject = $_POST['subject'];
    $grade = $_POST['grade'];

    $insert = $conn->prepare("INSERT INTO grades (student_id, subject, grade) VALUES (?, ?, ?)");
    $insert->bind_param("isi", $target_student_id, $subject, $grade);
    
    if ($insert->execute()) {
        $message = "<div class='alert alert-success alert-dismissible fade show custom-alert'><i class='bi bi-check-circle-fill me-2'></i>Grade added successfully! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $message = "<div class='alert alert-danger custom-alert'><i class='bi bi-x-circle-fill me-2'></i>Error adding grade.</div>";
    }
}

$students_query = "SELECT id, fullname, username FROM users WHERE role = 'student'";
$students_result = $conn->query($students_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Teacher Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 1rem 0;
        }
        
        .navbar-brand-custom {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand-custom i {
            font-size: 1.8rem;
        }
        
        .welcome-text {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 25px;
            color: white;
            font-weight: 500;
        }
        
        .btn-custom-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-custom-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(17, 153, 142, 0.4);
            color: white;
        }
        
        .btn-custom-outline {
            border: 2px solid rgba(255, 255, 255, 0.8);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
        }
        
        .btn-custom-outline:hover {
            background: white;
            color: #667eea;
            border-color: white;
        }
        
        .main-container {
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .custom-alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: none;
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border: none;
        }
        
        .card-header-custom h5 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .card-header-custom h5 i {
            font-size: 1.8rem;
        }
        
        .table-container {
            padding: 0;
        }
        
        .custom-table {
            margin: 0;
        }
        
        .custom-table thead {
            background: #f8f9fa;
        }
        
        .custom-table thead th {
            font-weight: 700;
            color: #495057;
            padding: 18px 20px;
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
            transform: scale(1.01);
        }
        
        .custom-table tbody td {
            padding: 20px;
            vertical-align: middle;
            color: #495057;
        }
        
        .student-name {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .student-username {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .student-id {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 700;
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
            align-items: center;
            flex-wrap: nowrap;
        }
        
        .btn-add-grade {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            display: inline-flex;
            align-items: center;
            font-size: 0.875rem;
            white-space: nowrap;
        }
        
        .btn-add-grade:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
        
        .btn-add-grade i {
            font-size: 1rem;
        }
        
        .btn-view-grades {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 4px 12px rgba(240, 147, 251, 0.3);
            display: inline-flex;
            align-items: center;
            font-size: 0.875rem;
            white-space: nowrap;
        }
        
        .btn-view-grades:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(240, 147, 251, 0.4);
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            color: white;
        }
        
        .btn-view-grades i {
            font-size: 1rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .empty-state p {
            font-size: 1.1rem;
            margin: 0;
        }
        
        .modal-custom .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }
        
        .modal-custom .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border: none;
        }
        
        .modal-custom .modal-title {
            font-weight: 700;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-custom .modal-body {
            padding: 30px;
        }
        
        .modal-custom .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .modal-custom .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        
        .modal-custom .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        }
        
        .modal-custom .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #f0f0f0;
        }
        
        .btn-modal-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            color: white;
        }
        
        .btn-modal-save:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom">
        <div class="container">
            <span class="navbar-brand-custom">
                <i class="bi bi-grid-fill"></i>
                Teacher Panel
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="welcome-text">
                    <i class="bi bi-person-circle me-1"></i>
                    <?php echo htmlspecialchars($_SESSION['fullname']); ?>
                </span>
                <a href="register_student.php" class="btn btn-custom-success btn-sm" data-bs-toggle="modal" data-bs-target="#registerModal">
                    <i class="bi bi-person-plus-fill me-1"></i>
                    Register Student
                </a>
                <a href="logout.php" class="btn btn-custom-outline btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <?php echo $message; ?>

        <div class="main-card">
            <div class="card-header-custom">
                <h5>
                    <i class="bi bi-people-fill"></i>
                    Student Master List
                </h5>
            </div>
            <div class="table-container">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th style="width: 100px;">ID</th>
                            <th>Student Information</th>
                            <th>Username</th>
                            <th class="text-center" style="width: 280px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students_result->num_rows > 0): ?>
                            <?php while($row = $students_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <span class="student-id">#<?php echo $row['id']; ?></span>
                                </td>
                                <td>
                                    <div class="student-name"><?php echo htmlspecialchars($row['fullname']); ?></div>
                                </td>
                                <td>
                                    <span class="student-username">
                                        <i class="bi bi-at"></i>
                                        <?php echo htmlspecialchars($row['username']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <button 
                                            class="btn btn-add-grade btn-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#gradeModal"
                                            data-id="<?php echo $row['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($row['fullname']); ?>"
                                        >
                                            <i class="bi bi-plus-circle-fill me-1"></i>
                                            Add Grade
                                        </button>
                                        <button 
                                            class="btn btn-view-grades btn-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewGradesModal"
                                            data-id="<?php echo $row['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($row['fullname']); ?>"
                                        >
                                            <i class="bi bi-eye-fill me-1"></i>
                                            View Grades
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>No students found. Click "Register Student" to add one.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade modal-custom" id="gradeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-journal-plus"></i>
                        Add Grade
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-person-badge me-1"></i>
                                Student Name
                            </label>
                            <input type="text" class="form-control" id="modalStudentName" readonly disabled>
                        </div>
                        
                        <input type="hidden" name="student_id" id="modalStudentId">

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-book me-1"></i>
                                Subject
                            </label>
                            <input type="text" name="subject" class="form-control" required placeholder="e.g. Science 101">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-clipboard-data me-1"></i>
                                Grade
                            </label>
                            <input type="number" name="grade" class="form-control" required step="0.01" placeholder="e.g. 1.75">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-modal-save">
                            <i class="bi bi-check-lg me-1"></i>
                            Save Grade
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Grades Modal -->
    <div class="modal fade modal-custom" id="viewGradesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h5 class="modal-title">
                        <i class="bi bi-clipboard-data"></i>
                        Student Grades
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 0;">
                    <div style="padding: 25px 30px; background: #f8f9fa; border-bottom: 1px solid #e0e0e0;">
                        <h6 style="margin: 0; color: #2c3e50; font-weight: 700;">
                            <i class="bi bi-person-circle me-2" style="color: #f5576c;"></i>
                            <span id="viewGradesStudentName"></span>
                        </h6>
                    </div>
                    <div id="gradesTableContainer" style="padding: 30px;">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3 text-muted">Loading grades...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Student Modal -->
    <div class="modal fade modal-custom" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <h5 class="modal-title">
                        <i class="bi bi-person-plus"></i>
                        Register New Student
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="registerForm">
                    <div class="modal-body">
                        <div id="registerMessage"></div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-person-badge me-1"></i>
                                Full Name
                            </label>
                            <input type="text" name="fullname" id="registerFullname" class="form-control" required placeholder="e.g. Juan Dela Cruz">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-at me-1"></i>
                                Username
                            </label>
                            <input type="text" name="username" id="registerUsername" class="form-control" required placeholder="e.g. juan2024">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Username must be unique
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-key me-1"></i>
                                Password
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" id="registerPassword" class="form-control" required value="student123">
                                <button class="btn btn-outline-secondary" type="button" id="toggleRegisterPassword">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-lightbulb me-1"></i>
                                Default password is <strong>student123</strong>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-modal-save" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                            <i class="bi bi-check-lg me-1"></i>
                            Create Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add Grade Modal
        const gradeModal = document.getElementById('gradeModal');
        gradeModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const studentId = button.getAttribute('data-id');
            const studentName = button.getAttribute('data-name');
            
            const inputName = gradeModal.querySelector('#modalStudentName');
            const inputId = gradeModal.querySelector('#modalStudentId');

            inputName.value = studentName;
            inputId.value = studentId;
        });

        // View Grades Modal
        const viewGradesModal = document.getElementById('viewGradesModal');
        viewGradesModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const studentId = button.getAttribute('data-id');
            const studentName = button.getAttribute('data-name');
            
            // Update student name in modal
            document.getElementById('viewGradesStudentName').textContent = studentName;
            
            // Fetch grades for this student
            fetchStudentGrades(studentId);
        });

        function fetchStudentGrades(studentId) {
            const container = document.getElementById('gradesTableContainer');
            
            // Show loading state
            container.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading grades...</p>
                </div>
            `;

            // Fetch grades using AJAX
            fetch('get_student_grades.php?student_id=' + studentId)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text(); // Get as text first to check what we're receiving
                })
                .then(text => {
                    // Try to parse as JSON
                    let data;
                    try {
                        data = JSON.parse(text);
                    } catch (e) {
                        console.error('Response text:', text);
                        throw new Error('Invalid JSON response');
                    }
                    
                    if (data.success && data.grades.length > 0) {
                        let tableHTML = `
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="bi bi-book me-2" style="color: #f5576c;"></i>Subject</th>
                                        <th class="text-center"><i class="bi bi-clipboard-data me-2" style="color: #f5576c;"></i>Grade</th>
                                        <th class="text-center"><i class="bi bi-patch-check me-2" style="color: #f5576c;"></i>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;
                        
                        data.grades.forEach(grade => {
                            let statusBadge = '';
                            if (grade.grade >= 70) {
                                statusBadge = '<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Passed</span>';
                            } else {
                                statusBadge = '<span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>Failed</span>';
                            }
                            
                            tableHTML += `
                                <tr>
                                    <td style="font-weight: 600; color: #2c3e50;">${grade.subject}</td>
                                    <td class="text-center" style="font-size: 1.3rem; font-weight: 700; color: #f5576c;">${grade.grade}</td>
                                    <td class="text-center">${statusBadge}</td>
                                </tr>
                            `;
                        });
                        
                        tableHTML += `
                                </tbody>
                            </table>
                            <div class="mt-3 p-3" style="background: #f8f9fa; border-radius: 12px;">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <div style="color: #6c757d; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Subjects</div>
                                        <div style="font-size: 1.8rem; font-weight: 700; color: #2c3e50;">${data.stats.total}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div style="color: #6c757d; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Average GPA</div>
                                        <div style="font-size: 1.8rem; font-weight: 700; color: #f5576c;">${data.stats.average}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div style="color: #6c757d; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Status</div>
                                        <div style="font-size: 1.3rem; font-weight: 700; color: ${data.stats.average >= 70 ? '#28a745' : '#dc3545'};">${data.stats.status}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        container.innerHTML = tableHTML;
                    } else {
                        container.innerHTML = `
                            <div class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 4rem; color: #dee2e6;"></i>
                                <h5 class="mt-3" style="color: #6c757d;">No Grades Found</h5>
                                <p style="color: #adb5bd;">This student doesn't have any grades yet.</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    container.innerHTML = `
                        <div class="alert alert-danger m-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Error loading grades.</strong><br>
                            <small>Make sure the file "get_student_grades.php" exists in your project directory.</small>
                        </div>
                    `;
                });
        }

        // Password toggle for register modal
        const toggleRegisterPassword = document.getElementById('toggleRegisterPassword');
        const registerPasswordField = document.getElementById('registerPassword');
        
        if (toggleRegisterPassword) {
            toggleRegisterPassword.addEventListener('click', function() {
                const type = registerPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
                registerPasswordField.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye-fill');
                icon.classList.toggle('bi-eye-slash-fill');
            });
        }

        // Handle register form submission
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const messageDiv = document.getElementById('registerMessage');
                const submitBtn = this.querySelector('button[type="submit"]');
                const formData = new FormData(this);
                
                // Disable submit button
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';
                
                // Send AJAX request
                fetch('register_student_ajax.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        messageDiv.innerHTML = `
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                ${data.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `;
                        
                        // Reset form
                        registerForm.reset();
                        document.getElementById('registerPassword').value = 'student123';
                        
                        // Reload page after 1.5 seconds to show new student
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        messageDiv.innerHTML = `
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                ${data.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    messageDiv.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            An error occurred. Please try again.
                        </div>
                    `;
                })
                .finally(() => {
                    // Re-enable submit button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Create Account';
                });
            });
        }

        // Clear register form when modal is closed
        const registerModal = document.getElementById('registerModal');
        if (registerModal) {
            registerModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('registerForm').reset();
                document.getElementById('registerPassword').value = 'student123';
                document.getElementById('registerMessage').innerHTML = '';
            });
        }
    </script>
</body>
</html>