<?php
session_start();
include('../includes/auth_check.php');
include('../config/db.php');

$user_id = $_SESSION['user_id'];

if(isset($_POST['add_student'])){

    $name = ucwords(strtolower(trim($_POST['name'])));
    $subjects = 'Maths,Science,English';
    $contact = trim($_POST['contact']);

    if(empty($name) || empty($contact)){
        echo "<div class='alert alert-danger'>All fields are required</div>";
    } else {

        $check = $conn->prepare("
            SELECT COUNT(*) FROM students 
            WHERE name = ? AND user_id = ?
        ");
        $check->execute([$name, $user_id]);

        if($check->fetchColumn() > 0){
            echo "<div class='alert alert-warning'>Student already exists</div>";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO students (user_id, name, subjects, contact)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([$user_id, $name, $subjects, $contact]);

            echo "<div class='alert alert-success'>Student added successfully</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>

    <link rel="stylesheet" href="../assets/css/add_student.css">
</head>
<body>

<div class="student-card">

    <div class="card-header">
        <h2>🎓 Add Student</h2>
        <p>Create a new student academic profile</p>
    </div>

    <form method="POST">

        <div class="form-group">
            <input 
                type="text" 
                name="name" 
                placeholder="Enter Student Name"
                required
            >
        </div>

        <div class="form-group">
            <input 
                type="text" 
                value="Maths, Science, English"
                disabled
            >
        </div>

        <div class="form-group">
            <input 
                type="text" 
                name="contact" 
                placeholder="Enter Contact Number"
                required
            >
        </div>

        <button name="add_student">Add Student</button>

    </form>

    <div class="back-btn">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>

</div>

</body>
</html>