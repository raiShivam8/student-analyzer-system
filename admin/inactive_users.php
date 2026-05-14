<?php
include('../includes/auth_check.php');
include('../config/db.php');
include('../includes/header.php');

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

// ✅ Fixed Query (handles latest login + never logged users)
$stmt = $conn->query("
    SELECT 
        users.name, 
        MAX(activity.last_login) AS last_login
    FROM users
    LEFT JOIN activity ON users.id = activity.user_id
    GROUP BY users.id
    HAVING last_login IS NULL 
       OR last_login < NOW() - INTERVAL 2 DAY
");

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Inactive Users</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/inactive_users.css">
</head>
<body>

<div class="inactive-container">

    <!-- Header -->
    <div class="page-header">

        <h2>⚠️ Inactive Users</h2>

        <p>
            Users who have not logged in for 2+ days
        </p>

    </div>

    <!-- Table Card -->
    <div class="table-card">

        <div class="table-responsive">

            <table>

                <tr>
                    <th>User Name</th>
                    <th>Last Login</th>
                    <th>Status</th>
                </tr>

                <?php if(empty($data)): ?>

                <tr>

                    <td colspan="3" class="empty-row">
                        No inactive users found
                    </td>

                </tr>

                <?php endif; ?>

                <?php foreach($data as $row): ?>

                <tr class="inactive-row">

                    <td class="user-name">
                        <?= $row['name']; ?>
                    </td>

                    <td>
                        <?= $row['last_login'] 
                            ? date('d M Y, h:i A', strtotime($row['last_login'])) 
                            : 'Never'; ?>
                    </td>

                    <td>
                        <span class="inactive-badge">
                            Inactive
                        </span>
                    </td>

                </tr>

                <?php endforeach; ?>

            </table>

        </div>

    </div>

    <!-- Back -->
    <div class="back-btn">

        <a href="dashboard.php">
            ⬅ Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>