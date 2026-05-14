<?php
$conn = new PDO("mysql:host=localhost;dbname=student_analyzer", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>