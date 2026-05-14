<?php
include('../includes/auth_check.php');
include('../config/db.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

header("Location: manage_students.php");
exit();

?>