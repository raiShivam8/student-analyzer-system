<?php
include('../includes/auth_check.php');
include('../config/db.php');

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE user_id = ?");
$stmt->execute([$user_id]);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Students</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/my_students.css">
</head>
<body>

<div class="students-container">

    <!-- Header -->
    <div class="page-header">
        <h2>🎓 My Students</h2>
        <p>Manage and view your added students</p>
    </div>

    <!-- Table Card -->
    <div class="table-card">

        <div class="table-responsive">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Subjects</th>
                    <th>Contact</th>
                </tr>

                <?php foreach($students as $row): ?>

                <tr>
                    <td><?= $row['id']; ?></td>

                    <td class="student-name">
                        <?= $row['name']; ?>
                    </td>

                    <td>
                        <?= $row['subjects']; ?>
                    </td>

                    <td>
                        <?= $row['contact']; ?>
                    </td>
                </tr>

                <?php endforeach; ?>

            </table>

        </div>

    </div>

    <!-- Back Button -->
    <div class="back-btn">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>

</div>

</body>
</html>