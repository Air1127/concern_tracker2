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
$success_message = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($student_id) || empty($email) || empty($course) || empty($password) || empty($confirm_password)) {
        $error_message = 'Please fill in all fields.';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{5}$/', $student_id)) {
        $error_message = 'Student ID must be in format: YYYY-MM-NNNNN (e.g., 2024-08-01132)';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
    } elseif (!in_array($course, ['BSIT', 'BSBA', 'BSED'])) {
        $error_message = 'Please select a valid course.';
    } else {
        try {
            // Check if student_id already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE student_id = ?");
            $stmt->execute([$student_id]);
            if ($stmt->fetch()) {
                $error_message = 'Student ID already exists. Please use a different ID.';
            } else {
                // Check if email already exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error_message = 'Email already exists. Please use a different email address.';
                } else {
                    // Hash password and insert new user
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $pdo->prepare("INSERT INTO users (student_id, email, password, course, role) VALUES (?, ?, ?, ?, 'student')");
                    $stmt->execute([$student_id, $email, $hashed_password, $course]);

                    $success_message = 'Registration successful! You can now login with your credentials.';
                }
            }
        } catch(PDOException $e) {
            $error_message = 'Database error. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ConcernTrack System</title>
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

            <?php if (!empty($success_message)): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="register.php" id="registerForm">
                <div class="form-group">
                    <label for="student_id">Student ID</label>
                    <input
                        type="text"
                        id="student_id"
                        name="student_id"
                        value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>"
                        required
                        placeholder="Enter your Student ID (e.g., 2024-08-01132)"
                        pattern="\d{4}-\d{2}-\d{5}"
                        title="Student ID must be in format: YYYY-MM-NNNNN"
                    >
                    <span class="error-text" id="student_id_error"></span>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        required
                        placeholder="Enter your email address"
                    >
                    <span class="error-text" id="email_error"></span>
                </div>

                <div class="form-group">
                    <label for="course">Course</label>
                    <select id="course" name="course" required>
                        <option value="">Select your course</option>
                        <option value="BSIT" <?php echo (isset($_POST['course']) && $_POST['course'] === 'BSIT') ? 'selected' : ''; ?>>BSIT (Bachelor of Science in Information Technology)</option>
                        <option value="BSBA" <?php echo (isset($_POST['course']) && $_POST['course'] === 'BSBA') ? 'selected' : ''; ?>>BSBA (Bachelor of Science in Business Administration)</option>
                        <option value="BSED" <?php echo (isset($_POST['course']) && $_POST['course'] === 'BSED') ? 'selected' : ''; ?>>BSED (Bachelor of Secondary Education)</option>
                    </select>
                    <span class="error-text" id="course_error"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Enter your password"
                        minlength="6"
                    >
                    <span class="error-text" id="password_error"></span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        required
                        placeholder="Confirm your password"
                        minlength="6"
                    >
                    <span class="error-text" id="confirm_password_error"></span>
                </div>

                <button type="submit" class="login-btn">Register</button>
            </form>

            <div class="login-footer">
                <p><a href="login.php" class="login-link">Already have an account? Login here</a></p>
            </div>
        </div>
    </div>

    <script src="js/validation.js"></script>
</body>
</html>