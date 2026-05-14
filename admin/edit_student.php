<?php
include('../includes/auth_check.php');
include('../config/db.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){
    $name = ucwords(strtolower(trim($_POST['name'])));
    $subjects = trim($_POST['subjects']);
    $contact = trim($_POST['contact']);

    $stmt = $conn->prepare("
        UPDATE students 
        SET name = ?, subjects = ?, contact = ?
        WHERE id = ?
    ");

    $stmt->execute([$name, $subjects, $contact, $id]);

    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/edit_student.css">
</head>
<body>

<div class="edit-container">
    <div class="edit-card">

        <div class="card-header">
            <h2>✏️ Edit Student</h2>
            <p>Update student academic information</p>
        </div>

        <form method="POST">

            <div class="form-group">
                <label>Student Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($student['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Subjects</label>
                <input type="text" name="subjects" value="<?= htmlspecialchars($student['subjects']); ?>" required>
            </div>

            <div class="form-group">
                <label>Contact</label>
                <input type="text" name="contact" value="<?= htmlspecialchars($student['contact']); ?>" required>
            </div>

            <button name="update">Update Student</button>

        </form>

        <div class="back-btn">
            <a href="students.php">⬅ Back</a>
        </div>

    </div>
</div>

</body>
</html>