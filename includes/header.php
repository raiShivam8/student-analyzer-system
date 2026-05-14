<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Analyzer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/css/admin_theme.css">
    <link rel="stylesheet" href="../assets/css/admin_sidebar.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body>

    <!-- Toggle Button (Mobile) -->
    <button class="btn btn-dark d-md-none m-2" onclick="toggleSidebar()">☰</button>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <h4 class="text-white text-center mb-4">Admin Panel</h4>

        <a href="../admin/dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            📊 Dashboard
        </a>

        <a href="../admin/manage_students.php" class="<?= ($current_page == 'manage_students.php') ? 'active' : '' ?>">
            🎓 Manage Students
        </a>

        <a href="../admin/students.php" class="<?= ($current_page == 'students.php') ? 'active' : '' ?>">
            📊 Student Performance
        </a>

        <a href="../admin/add_marks.php" class="<?= ($current_page == 'add_marks.php') ? 'active' : '' ?>">
            ➕ Add Marks
        </a>

        <a href="../admin/users.php" class="<?= ($current_page == 'users.php') ? 'active' : '' ?>">
            👥 Manage Users
        </a>

        <a href="../admin/inactive_users.php" class="<?= ($current_page == 'inactive_users.php') ? 'active' : '' ?>">
            ⚠️ Inactive Users
        </a>

        <a href="../auth/logout.php">
            🚪 Logout
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">