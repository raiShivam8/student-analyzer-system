<?php
include('../includes/auth_check.php');
include('../config/db.php');

if(isset($_POST['add'])){

    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];

    $stmt = $conn->prepare("INSERT INTO marks (student_id, subject, marks, exam_date) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$student_id, $subject, $marks]);

    echo "Marks Added!";
}

// fetch students of logged-in user
$user_id = $_SESSION['user_id'];
$students = $conn->prepare("SELECT * FROM students WHERE user_id=?");
$students->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Marks</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/add_marks.css">
</head>
<body>

<div class="marks-card">

    <h2>📘 Add Student Marks</h2>
    <p>Manage academic performance records</p>

    <form method="POST">

        <!-- Student -->
        <div class="form-group">
            <select name="student_id" required>

                <option value="">Select Student</option>

                <?php foreach($students as $s): ?>

                    <option value="<?= $s['id']; ?>">
                        <?= $s['name']; ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <!-- Subject -->
        <div class="form-group">
            <input 
                type="text" 
                name="subject" 
                placeholder="Enter Subject"
                required
            >
        </div>

        <!-- Marks -->
        <div class="form-group">
            <input 
                type="number" 
                name="marks" 
                placeholder="Enter Marks"
                required
            >
        </div>

        <!-- Button -->
        <button name="add">Add Marks</button>

    </form>

</div>

</body>
</html>

<a href="dashboard.php">Back</a>