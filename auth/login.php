<?php
require_once '../config/config.php';
require_once '../includes/auth.php';

$auth = new Auth();
if ($auth->isLoggedIn()) {
    if ($_SESSION['role'] === 'lecturer') {
        header("Location: ../lecturers/dashboard.php");
    } else {
        header("Location: ../students/dashboard.php");
    }
    exit;
}

$error = '';
if ($_POST) {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);
    
    if ($auth->login($username, $password)) {
        if ($_SESSION['role'] === 'lecturer') {
            header("Location: ../lecturers/dashboard.php");
        } else {
            header("Location: ../students/dashboard.php");
        }
        exit;
    } else {
        $error = 'Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Class Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-form">
            <h1>Class Management System</h1>
            <h2>Login</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <div class="demo-credentials">
                <h3>Demo Credentials:</h3>
                <p><strong>Lecturer:</strong> john_lecturer / password123</p>
                <p><strong>Student:</strong> alice_student / password123</p>
            </div>
        </div>
    </div>
</body>
</html>