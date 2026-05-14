<?php
include('../includes/auth_check.php');
include('../config/db.php');
include('../includes/header.php');
include('../includes/nav.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$data = $conn->query("
    SELECT 
        marks.id,
        students.name AS student_name,
        marks.subject,
        marks.marks,
        marks.exam_date
    FROM marks
    JOIN students ON marks.student_id = students.id
    ORDER BY marks.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="../assets/css/marks.css?v=2">

<h2 class="mb-4">Students Marks List</h2>

<div class="table-wrapper">
    <div class="table-scroll">

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Subject</th>
                <th>Marks</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if(empty($data)): ?>
                <tr>
                    <td colspan="7" class="text-center">No marks found</td>
                </tr>
            <?php endif; ?>

            <?php foreach($data as $row): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['student_name']); ?></td>
                    <td><?= htmlspecialchars($row['subject']); ?></td>

                    <td class="<?= ($row['marks'] < 40) ? 'weak-mark' : ''; ?>">
                        <?= $row['marks']; ?>
                    </td>

                    <td><?= $row['exam_date']; ?></td>

                    <td>
                        <?php if($row['marks'] < 40): ?>
                            <span class="badge bg-danger">Weak</span>
                        <?php else: ?>
                            <span class="badge bg-success">Good</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="edit_marks.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">
                            ✏ Edit
                        </a>

                        <a 
                            href="delete_marks.php?id=<?= $row['id']; ?>" 
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure you want to delete this marks entry?')"
                        >
                            🗑 Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    </div>
</div>

<br>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

<?php include('../includes/footer.php'); ?>