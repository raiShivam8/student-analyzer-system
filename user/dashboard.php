<?php
include('../includes/auth_check.php');

if($_SESSION['role'] != 'user'){
    die("Access Denied");
}

include('../includes/nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/user_dashboard.css">
</head>
<body>

<div class="dashboard-container">

    <!-- Header -->
    <div class="dashboard-header">
        <h2>🎓 User Dashboard</h2>
        <p>Manage your students and academic records</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="dashboard-grid">

        <!-- Add Student -->
        <a href="add_student.php" class="dashboard-card">
            <div class="icon">➕</div>
            <h3>Add Student</h3>
            <p>Create and manage student records</p>
        </a>

        <!-- My Students -->
        <a href="my_students.php" class="dashboard-card">
            <div class="icon">👨‍🎓</div>
            <h3>My Students</h3>
            <p>View all your added students</p>
        </a>

        <!-- View Marks -->
        <a href="view_marks.php" class="dashboard-card">
            <div class="icon">📊</div>
            <h3>View Marks</h3>
            <p>Track student performance</p>
        </a>

        <!-- Logout -->
        <a href="../auth/logout.php" class="dashboard-card logout-card">
            <div class="icon">🚪</div>
            <h3>Logout</h3>
            <p>Securely sign out</p>
        </a>

    </div>

</div>

</body>
</html>