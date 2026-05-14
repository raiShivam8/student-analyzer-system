<?php
include('../includes/auth_check.php');
include('../config/db.php');
include('../includes/header.php');
include('../includes/nav.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

if(!isset($_GET['id'])){
    header("Location: students.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("
    SELECT 
        marks.*,
        students.name AS student_name
    FROM marks
    JOIN students ON marks.student_id = students.id
    WHERE marks.id = ?
");

$stmt->execute([$id]);

$mark = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$mark){
    die("Marks record not found");
}

if(isset($_POST['update'])){

    $subject = trim($_POST['subject']);
    $marks = trim($_POST['marks']);
    $exam_date = $_POST['exam_date'];

    if(empty($subject) || $marks === "" || empty($exam_date)){

        echo "<div class='alert alert-danger'>All fields are required</div>";

    } elseif($marks < 0 || $marks > 100){

        echo "<div class='alert alert-danger'>Marks must be between 0 and 100</div>";

    } else {

        $update = $conn->prepare("
            UPDATE marks 
            SET subject = ?, marks = ?, exam_date = ?
            WHERE id = ?
        ");

        $update->execute([
            $subject,
            $marks,
            $exam_date,
            $id
        ]);

        header("Location: students.php");
        exit();
    }
}
?>

<h2>Edit Marks</h2>

<form method="POST">

    <input 
        type="text" 
        value="<?= htmlspecialchars($mark['student_name']); ?>" 
        disabled
    ><br><br>

    <input 
        type="text" 
        name="subject" 
        value="<?= htmlspecialchars($mark['subject']); ?>" 
        required
    ><br><br>

    <input 
        type="number" 
        name="marks" 
        value="<?= $mark['marks']; ?>" 
        min="0"
        max="100"
        required
    ><br><br>

    <input 
        type="date" 
        name="exam_date" 
        value="<?= $mark['exam_date']; ?>" 
        required
    ><br><br>

    <button name="update">
        Update Marks
    </button>

</form>

<br>

<a href="students.php">Back</a>

<?php include('../includes/footer.php'); ?>