<?php
session_start();

if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

include('../config/db.php');

$error = "";

if(isset($_POST['login'])){

    $email = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        $activity = $conn->prepare("
            INSERT INTO activity (user_id, last_login) 
            VALUES (?, NOW())
            ON DUPLICATE KEY UPDATE last_login = NOW()
        ");
        $activity->execute([$user['id']]);

        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit();

    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Analyze - Login</title>

    <link rel="stylesheet" href="../assets/css/login.css?v=2">
</head>
<body>

<div class="auth-wrapper">

    <div class="info-panel">
        <div class="brand-badge">🎓 Student Analyzer</div>

        <h1>Welcome back to smarter learning.</h1>

        <p>
            Continue tracking student marks, identify weak subjects,
            monitor progress, and improve academic performance.
        </p>

        <div class="features-grid">
            <div class="feature-card">📊 View Performance</div>
            <div class="feature-card">📚 Subject Reports</div>
            <div class="feature-card">⚠️ Weak Student Alerts</div>
            <div class="feature-card">🏆 Improve Results</div>
        </div>
    </div>

    <div class="login-card">

        <div class="form-icon">🔐</div>

        <h2>Login Account</h2>
        <p>Access your Student Analyzer dashboard</p>

        <?php if(!empty($error)): ?>
            <div class="error-box">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button name="login">Login Now</button>

        </form>

        <div class="form-footer">
            Don't have an account?
            <a href="register.php">Register</a>
        </div>

    </div>

</div>

</body>
</html>