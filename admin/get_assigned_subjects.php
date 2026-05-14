<?php
include('../config/db.php');

$student_id = $_GET['student_id'] ?? 0;

$stmt = $conn->prepare("
    SELECT subject 
    FROM marks 
    WHERE student_id = ?
    ORDER BY id DESC
");
$stmt->execute([$student_id]);

$data = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($data);

?>