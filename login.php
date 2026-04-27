<?php
require_once 'db.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: student_dashboard.php');
    }
    exit();
}

$error_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id_email = trim($_POST['student_id_email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($student_id_email) || empty($password)) {
        $error_message = 'Please fill in all fields.';
    } else {
        try {
            // Check user in database
            $stmt = $pdo->prepare("SELECT * FROM users WHERE student_id = ? OR email = ?");
            $stmt->execute([$student_id_email, $student_id_email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['student_id'] = $user['student_id'];
                $_SESSION['username'] = $user['student_id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['course'] = $user['course'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header('Location: admin_dashboard.php');
                } else {
                    header('Location: student_dashboard.php');
                }
                exit();
            } else {
                $error_message = 'Invalid username/email or password.';
            }
        } catch(PDOException $e) {
            $error_message = 'Database error. Please try again.';
        }
    }
}

// Get remembered username if exists
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ConcernTrack System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>ConcernTrack</h1>
                <p>Student Concern Management System</p>
            </div>
            
            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <form class="login-form" method="POST" action="login.php" id="loginForm">
                <div class="form-group">
                    <label for="student_id_email">Student ID or Email</label>
                    <input 
                        type="text" 
                        id="student_id_email" 
                        name="student_id_email" 
                        value=""
                        required
                        placeholder="Enter your Student ID or email"
                    >
                    <span class="error-text" id="student_id_email_error"></span>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="Enter your password"
                    >
                    <span class="error-text" id="password_error"></span>
                </div>
                
                <div class="form-options">
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>
                
                <button type="submit" class="login-btn">Login</button>
            </form>
            
            <div class="login-footer">
                <p>Test Accounts:</p>
                <small>Student: 2024-08-01132 / password123</small><br>
                <small>Admin: admin1 / password123</small>
                <p><a href="register.php" class="register-link">Don't have an account? Register here</a></p>
            </div>
        </div>
    </div>
    
    <script src="js/validation.js"></script>
</body>
</html>
