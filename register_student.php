<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'student';

    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "<div class='alert alert-danger alert-custom'><i class='bi bi-exclamation-triangle-fill me-2'></i>Username already taken!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, fullname) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hashed_password, $role, $fullname);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success alert-custom'><i class='bi bi-check-circle-fill me-2'></i>Student Account Created Successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger alert-custom'><i class='bi bi-x-circle-fill me-2'></i>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand-custom {
            font-size: 1.5rem;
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
            font-size: 1.8rem;
            color: #667eea;
            -webkit-text-fill-color: initial;
        }
        
        .btn-back {
            background: rgba(102, 126, 234, 0.1);
            border: 2px solid #667eea;
            color: #667eea;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: #667eea;
            color: white;
        }
        
        .btn-logout {
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
        }
        
        .main-container {
            padding: 60px 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 35px 40px;
            text-align: center;
        }
        
        .card-header-custom i {
            font-size: 3.5rem;
            margin-bottom: 15px;
            animation: bounce 2s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .card-header-custom h5 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .card-header-custom p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .card-body-custom {
            padding: 40px;
        }
        
        .alert-custom {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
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
        
        .form-group-custom {
            margin-bottom: 25px;
        }
        
        .form-label-custom {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }
        
        .form-label-custom i {
            color: #11998e;
            font-size: 1.1rem;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i.input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #11998e;
            font-size: 1.2rem;
            z-index: 10;
        }
        
        .form-control-custom {
            padding: 14px 18px 14px 48px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-control-custom:focus {
            border-color: #11998e;
            box-shadow: 0 0 0 0.2rem rgba(17, 153, 142, 0.15);
            background: white;
        }
        
        .help-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .help-text i {
            color: #11998e;
        }
        
        .btn-create {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(17, 153, 142, 0.4);
            color: white;
        }
        
        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(17, 153, 142, 0.5);
            background: linear-gradient(135deg, #38ef7d 0%, #11998e 100%);
            color: white;
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            z-index: 10;
            font-size: 1.2rem;
        }
        
        .password-toggle:hover {
            color: #11998e;
        }
        
        .feature-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
        }
        
        .feature-box h6 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .feature-box h6 i {
            color: #11998e;
            font-size: 1.3rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .feature-list li {
            padding: 8px 0;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .feature-list li i {
            color: #11998e;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom">
        <div class="container">
            <span class="navbar-brand-custom">
                <i class="bi bi-gear-fill"></i>
                Admin Panel
            </span>
            <div class="d-flex align-items-center gap-2">
                <a href="admin_dashboard.php" class="btn btn-back btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Dashboard
                </a>
                <a href="logout.php" class="btn btn-logout btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="register-card">
            <div class="card-header-custom">
                <i class="bi bi-person-plus-fill"></i>
                <h5>Register New Student</h5>
                <p>Create a new student account</p>
            </div>
            <div class="card-body-custom">
                <?php echo $message; ?>
                
                <form method="POST" action="">
                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <i class="bi bi-person-badge"></i>
                            Full Name
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-person-fill input-icon"></i>
                            <input type="text" name="fullname" class="form-control form-control-custom" required placeholder="e.g. Juan Dela Cruz">
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <i class="bi bi-at"></i>
                            Username
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-person-circle input-icon"></i>
                            <input type="text" name="username" class="form-control form-control-custom" required placeholder="e.g. juan2024">
                        </div>
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Username must be unique
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <i class="bi bi-key"></i>
                            Password
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-shield-lock input-icon"></i>
                            <input type="text" name="password" id="passwordField" class="form-control form-control-custom" required value="student123">
                            <i class="bi bi-eye-fill password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="help-text">
                            <i class="bi bi-lightbulb"></i>
                            Default password is set to <strong>student123</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-create w-100">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Create Account
                    </button>
                </form>

                <div class="feature-box">
                    <h6>
                        <i class="bi bi-shield-check"></i>
                        Security Features
                    </h6>
                    <ul class="feature-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Password encryption enabled
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            SQL injection protection
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Secure session management
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle functionality
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('passwordField');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
            this.classList.toggle('bi-eye-fill');
            this.classList.toggle('bi-eye-slash-fill');
        });
    </script>
</body>
</html>