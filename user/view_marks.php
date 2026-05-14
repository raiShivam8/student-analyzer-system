<?php
session_start();
include('../includes/auth_check.php');
include('../config/db.php');



$user_id = $_SESSION['user_id'];

// ✅ Get student details
$studentStmt = $conn->prepare("
    SELECT id, name, subjects
    FROM students
    WHERE user_id = ?
");

$studentStmt->execute([$user_id]);
$student = $studentStmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("
    SELECT marks.*, students.name AS student_name
    FROM marks
    JOIN students ON marks.student_id = students.id
    WHERE students.user_id = ?
");

$stmt->execute([$user_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
$count = 0;

foreach ($data as $row) {
    $total += $row['marks'];
    $count++;
}

$avg = $count ? $total / $count : 0;

echo "Logged in user id: " . $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Marks</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/view_marks.css">
</head>

<body>

    <div class="marks-container">

        <!-- Header -->
        <div class="page-header">
            <h2>📊 Student Marks Report</h2>
            <p>Track academic performance and pending subjects</p>
        </div>

        <!-- Average Marks Card -->
        <div class="avg-card">

            <h3>Average Marks</h3>

            <div class="avg-number">
                <?= round($avg, 2); ?>
            </div>

        </div>

        <!-- Table Card -->
        <div class="table-card">

            <div class="table-responsive">

                <table>

                    <tr>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Status</th>
                    </tr>

                    <!-- ✅ Added Marks -->
                    <?php foreach ($data as $row): ?>

                        <tr>

                            <td class="student-name">
                                <?= $row['student_name']; ?>
                            </td>

                            <td>
                                <?= $row['subject']; ?>
                            </td>

                            <td>
                                <?= $row['marks']; ?>
                            </td>

                            <td>

                                <?php if ($row['marks'] < 40): ?>

                                    <span class="status weak">
                                        Weak
                                    </span>

                                <?php else: ?>

                                    <span class="status good">
                                        Good
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <!-- ✅ Remaining Subjects -->
                    <?php

                    $subjects = explode(',', $student['subjects']);

                    $givenSubjects = [];

                    foreach ($data as $d) {
                        $givenSubjects[] = trim($d['subject']);
                    }

                    foreach ($subjects as $sub):

                        $sub = trim($sub);

                        if (!in_array($sub, $givenSubjects)):
                    ?>

                            <tr class="pending-row">

                                <td>
                                    <?= $student['name']; ?>
                                </td>

                                <td>
                                    <?= $sub; ?>
                                </td>

                                <td class="pending-mark">
                                    Not Given
                                </td>

                                <td>
                                    <span class="pending-badge">
                                        ⚠️ Marks not given by teacher yet
                                    </span>
                                </td>

                            </tr>

                    <?php
                        endif;
                    endforeach;
                    ?>

                </table>

            </div>

        </div>

        <!-- Back -->
        <div class="back-btn">
            <a href="dashboard.php">⬅ Back to Dashboard</a>
        </div>

    </div>

</body>

</html>