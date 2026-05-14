<?php
include('../includes/auth_check.php');
include('../config/db.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

if(!isset($_GET['id'])){
    header("Location: students.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("
    DELETE FROM marks 
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: students.php");
exit();
?>