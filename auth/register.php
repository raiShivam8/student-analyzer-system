<?php
include('../config/db.php');

if(isset($_POST['register'])){

    $name = ucwords(strtolower(trim($_POST['name'])));
    $email = strtolower(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password, role) 
        VALUES (?, ?, ?, 'user')
    ");
    
    if($stmt->execute([$name, $email, $password])){
        header("Location: login.php");
        exit();
    } else {
        echo "Registration Failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Analyze - Register</title>

    <link rel="stylesheet" href="../assets/css/register.css?v=2">
</head>
<body>

<div class="auth-wrapper">

    <div class="info-panel">
        <div class="brand-badge">🎓 Student Analyzer</div>

        <h1>Track learning. Improve performance.</h1>

        <p>
            A simple academic performance system to manage students,
            analyze marks, identify weak subjects, and support better growth.
        </p>

        <div class="features-grid">
            <div class="feature-card">📊 Performance Tracking</div>
            <div class="feature-card">🧠 Weak Subject Detection</div>
            <div class="feature-card">📈 Smart Analytics</div>
            <div class="feature-card">🏆 Better Results</div>
        </div>
    </div>

    <div class="register-card">

        <div class="form-icon">📘</div>

        <h2>Create Account</h2>
        <p>Start analyzing student performance</p>

        <form method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create password" required>
            </div>

            <button name="register">Register Now</button>

        </form>

        <div class="form-footer">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </div>

</div>

</body>
</html>