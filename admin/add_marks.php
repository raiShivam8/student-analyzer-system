<?php
include('../includes/auth_check.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

include('../config/db.php');
include('../includes/header.php');
include('../includes/nav.php');

// ✅ Fetch students + count of marks
$students = $conn->query("
    SELECT 
        students.id,
        students.name,
        students.subjects,
        COUNT(marks.id) as total_marks
    FROM students
    LEFT JOIN marks ON students.id = marks.student_id
    GROUP BY students.id
")->fetchAll(PDO::FETCH_ASSOC);


// ✅ Add Marks Logic
if (isset($_POST['submit'])) {

    $student_id = $_POST['student_id'];
    $subject = trim($_POST['subject']);
    $marks = $_POST['marks'];
    $exam_date = $_POST['exam_date'];

    if($marks < 0 || $marks > 100){
        echo "<div class='alert alert-danger'>Marks must be between 0 and 100</div>";
    } else {

        $check = $conn->prepare("
            SELECT COUNT(*) FROM marks 
            WHERE student_id = ? AND subject = ?
        ");
        $check->execute([$student_id, $subject]);

        if ($check->fetchColumn() > 0) {
            echo "<div class='alert alert-warning'>Marks already added for this subject</div>";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO marks (student_id, subject, marks, exam_date)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$student_id, $subject, $marks, $exam_date]);

            echo "<div class='alert alert-success'>Marks added successfully</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Marks</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/admin_add_marks.css?v=2">
</head>
<body>

<div class="marks-container">

    <!-- Header -->
    <div class="page-header">
        <h2>📘 Add Student Marks</h2>
        <p>Manage and update student academic performance</p>
    </div>

    <!-- Card -->
    <div class="marks-card">

        <form method="POST">

            <!-- Student Dropdown -->
            <div class="form-group">

                <label>Select Student</label>

                <select 
                    id="student"
                    name="student_id"
                    onchange="loadSubjects()"
                    required
                >

                    <option value="">Select Student</option>

                    <?php foreach ($students as $s): 
                    
                        // ✅ Highlight if all 3 subjects completed
                        $isCompleted = ($s['total_marks'] == 3);
                    ?>

                    <option 
                        value="<?= $s['id']; ?>"
                        data-subjects="<?= htmlspecialchars($s['subjects']); ?>"
                        <?= $isCompleted ? 'class="completed-student"' : '' ?>
                    >

                        <?= $s['name']; ?>

                        <?= $isCompleted ? ' ✅ Completed' : '' ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Subject -->
            <div class="form-group">

                <label>Select Subject</label>

                <select id="subject" name="subject" required>

                    <option value="">Select Subject</option>

                </select>

            </div>

            <!-- Marks -->
            <div class="form-group">

                <label>Enter Marks</label>

                <input 
                    type="number"
                    name="marks"
                    placeholder="Marks (0-100)"
                    required
                >

            </div>

            <!-- Date -->
            <div class="form-group">

                <label>Exam Date</label>

                <input 
                    type="date"
                    name="exam_date"
                    required
                >

            </div>

            <!-- Button -->
            <button name="submit">
                ➕ Add Marks
            </button>

        </form>

    </div>

</div>

</body>
</html>

<script>
function loadSubjects(){

    let student = document.getElementById("student");
    let selected = student.value;

    let subjectDropdown = document.getElementById("subject");
    subjectDropdown.innerHTML = "<option value=''>Select Subject</option>";

    if(!selected) return;

    let subjectArray = ["Maths", "Science", "English"];

    fetch("get_assigned_subjects.php?student_id=" + selected)
    .then(res => res.json())
    .then(assigned => {

        let recent = assigned.length > 0 ? assigned[0] : null;
        let already = assigned.slice(1);

        subjectArray.forEach(function(sub){

            let option = document.createElement("option");

            if(recent && sub === recent){
                option.text = sub + " (Recently Selected)";
                option.value = sub;
            }
            else if(already.includes(sub)){
                option.text = sub + " (Already Selected)";
                option.value = sub;
                option.disabled = true;
            }
            else{
                option.text = sub + " (Remaining)";
                option.value = sub;
            }

            subjectDropdown.appendChild(option);
        });

    })
    .catch(err => console.log(err));
}
</script>

<?php include('../includes/footer.php'); ?>