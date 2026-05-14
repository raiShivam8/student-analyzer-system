<?php
include('../includes/auth_check.php');
include('../config/db.php');
include('../includes/header.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

include('../includes/nav.php');

$total_students = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$weak_students = $conn->query("SELECT COUNT(*) FROM marks WHERE marks < 40")->fetchColumn();
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();

$recent_users = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

/* ✅ FIXED HERE: course → subjects */
$recent_students = $conn->query("
    SELECT id, name, subjects, contact 
    FROM students 
    ORDER BY id 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$weak_students_list = $conn->query("
    SELECT students.name, marks.subject, marks.marks
    FROM students
    JOIN marks ON students.id = marks.student_id
    WHERE marks.marks < 40
")->fetchAll(PDO::FETCH_ASSOC);

$inactive_users = $conn->query("
    SELECT users.id, users.name, users.email, activity.last_login
    FROM users
    LEFT JOIN activity ON users.id = activity.user_id
    WHERE activity.last_login IS NULL 
       OR activity.last_login < NOW() - INTERVAL 7 DAY
")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Admin Dashboard</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css">
</head>
<body>

<div class="dashboard-container">

    <!-- Header -->
    <div class="dashboard-header">
        <h1>🎓 Admin Dashboard</h1>
        <p>
            Monitor students, users and academic performance
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">

        <div class="stats-card">
            <div class="stats-icon">📊</div>

            <h5>Total Students</h5>

            <h2><?= $total_students; ?></h2>
        </div>

        <div class="stats-card warning">
            <div class="stats-icon">⚠️</div>

            <h5>Weak Entries</h5>

            <h2><?= $weak_students; ?></h2>
        </div>

        <div class="stats-card success">
            <div class="stats-icon">👥</div>

            <h5>Total Users</h5>

            <h2><?= $total_users; ?></h2>
        </div>

    </div>


    <!-- Tables -->
    <div class="table-grid">

        <!-- Recent Users -->
        <div class="dashboard-card">

            <div class="card-header">

                <h4>👥 Recent Users</h4>

                <a href="users.php">
                    View All →
                </a>

            </div>

            <div class="table-responsive">

                <table>

                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>

                    <?php foreach($recent_users as $user): ?>

                    <tr>

                        <td><?= $user['name']; ?></td>

                        <td><?= $user['email']; ?></td>

                        <td>
                            <span class="role-badge">
                                <?= $user['role']; ?>
                            </span>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </table>

            </div>

        </div>


        <!-- Recent Students -->
        <div class="dashboard-card">

            <div class="card-header">

                <h4>🎓 Student Entries</h4>

                <a href="students.php">
                    View All →
                </a>

            </div>

            <div class="table-responsive">

                <table>

                    <tr>
                        <th>Name</th>
                        <th>Subjects</th>
                    </tr>

                    <?php foreach($recent_students as $student): ?>

                    <tr>

                        <td><?= $student['name']; ?></td>

                        <td>
                            <?= $student['subjects'] ?? 'N/A'; ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </table>

            </div>

        </div>

    </div>


    <!-- Weak Students -->
    <div class="dashboard-card full-width">

        <div class="card-header">
            <h4>⚠️ Weak Students</h4>
        </div>

        <div class="table-responsive">

            <table>

                <tr>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Marks</th>
                </tr>

                <?php foreach($weak_students_list as $w): ?>

                <tr class="warning-row">

                    <td><?= $w['name']; ?></td>

                    <td><?= $w['subject']; ?></td>

                    <td>
                        <span class="weak-mark">
                            <?= $w['marks']; ?>
                        </span>
                    </td>

                </tr>

                <?php endforeach; ?>

            </table>

        </div>

    </div>


    <!-- Inactive Users -->
    <div class="dashboard-card full-width mt">

        <div class="card-header">

            <h4>⚠️ Inactive Users (2+ days)</h4>

            <a href="inactive_users.php">
                View All →
            </a>

        </div>

        <div class="table-responsive">

            <table>

                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Last Login</th>
                </tr>

                <?php foreach($inactive_users as $u): ?>

                <tr class="inactive-row">

                    <td><?= $u['name']; ?></td>

                    <td><?= $u['email']; ?></td>

                    <td>
                        <?= $u['last_login'] ?? 'Never'; ?>
                    </td>

                </tr>

                <?php endforeach; ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>
<?php include('../includes/footer.php'); ?>