<?php
include('../includes/auth_check.php');
include('../config/db.php');
include('../includes/header.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$search = "";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){

    $search = trim($_GET['search']);

    $stmt = $conn->prepare("
        SELECT 
            students.*, 
            users.name AS user_name
        FROM students
        JOIN users ON students.user_id = users.id
        WHERE 
            students.name LIKE ?
            OR students.subjects LIKE ?
            OR students.contact LIKE ?
            OR users.name LIKE ?
        ORDER BY students.id
    ");

    $stmt->execute([
        "%$search%",
        "%$search%",
        "%$search%",
        "%$search%"
    ]);

} else {

    $stmt = $conn->query("
        SELECT 
            students.*, 
            users.name AS user_name
        FROM students
        JOIN users ON students.user_id = users.id
        ORDER BY students.id
    ");
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>All Students</title>

    <link rel="stylesheet" href="../assets/css/students.css">
</head>
<body>

<div class="students-container">

    <div class="page-header">
        <h2>🎓 Student Management</h2>
        <p>View, search and manage all student records</p>
    </div>

    <div class="search-card">
        <form method="GET" class="search-form">

            <input 
                type="text"
                name="search"
                placeholder="🔍 Search by name, subject, contact..."
                value="<?= htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>

        </form>
    </div>

    <div class="table-card">
        <div class="table-responsive">

            <table>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Subjects</th>
                    <th>Contact</th>
                    <th>Added By</th>
                    <th>Action</th>
                </tr>

                <?php if(empty($students)): ?>
                    <tr>
                        <td colspan="6" class="empty-row">
                            ❌ No students found
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach($students as $row): ?>
                <tr>
                    <td><?= $row['id']; ?></td>

                    <td class="student-name">
                        <?= htmlspecialchars($row['name']); ?>
                    </td>

                    <td>
                        <?php
                        $allSubjects = explode(',', $row['subjects']);

                        $markStmt = $conn->prepare("
                            SELECT subject 
                            FROM marks 
                            WHERE student_id = ?
                        ");

                        $markStmt->execute([$row['id']]);

                        $assignedSubjects = $markStmt->fetchAll(PDO::FETCH_COLUMN);

                        foreach($allSubjects as $sub):

                            $sub = trim($sub);

                            if($sub == ""){
                                continue;
                            }

                            $isSelected = in_array($sub, $assignedSubjects);
                        ?>

                            <span class="<?= $isSelected ? 'selected-subject' : 'remaining-subject'; ?>">
                                <?= htmlspecialchars($sub); ?>
                            </span>

                        <?php endforeach; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['contact']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['user_name']); ?>
                    </td>

                    <td>
                        <div class="action-buttons">

                            <a 
                                href="edit_student.php?id=<?= $row['id']; ?>"
                                class="edit-btn"
                            >
                                ✏ Edit
                            </a>

                            <a 
                                href="delete_student.php?id=<?= $row['id']; ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this student?')"
                            >
                                🗑 Delete
                            </a>

                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>

            </table>

        </div>
    </div>

    <div class="back-btn">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>

</div>

</body>
</html>