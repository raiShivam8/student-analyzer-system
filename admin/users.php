<?php
include('../includes/auth_check.php');
include('../config/db.php');
include('../includes/header.php');
include('../includes/nav.php');

$users = $conn->query("
    SELECT users.*, activity.last_login, activity.last_submission
    FROM users
    LEFT JOIN activity ON users.id = activity.user_id
")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>All Users</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/users.css?v=2">
</head>
<body>

<div class="users-container">

    <!-- Header -->
    <div class="page-header">

        <h2>👥 All Users</h2>

        <p>
            Manage registered users and monitor activity
        </p>

    </div>


    <!-- Table Card -->
    <div class="table-card">

        <div class="table-responsive">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Last Active</th>
                    <th>Status</th>
                </tr>

                <?php if(empty($users)): ?>

                <tr>

                    <td colspan="6" class="empty-row">
                        No users found
                    </td>

                </tr>

                <?php endif; ?>


                <?php foreach($users as $user): 

                    $isInactive = (
                        $user['last_login'] &&
                        strtotime($user['last_login']) < strtotime('-7 days')
                    );
                ?>

                <tr class="<?= $isInactive ? 'inactive-row' : ''; ?>">

                    <td><?= $user['id']; ?></td>

                    <td class="user-name">
                        <?= $user['name']; ?>
                    </td>

                    <td>
                        <?= $user['email']; ?>
                    </td>

                    <td>

                        <span class="role-badge">

                            <?= ucfirst($user['role']); ?>

                        </span>

                    </td>

                    <td>

                        <?= $user['last_login'] 
                            ? date('d M Y, h:i A', strtotime($user['last_login'])) 
                            : 'Never'; ?>

                    </td>

                    <td>

                        <?php if($isInactive): ?>

                            <span class="status inactive">
                                Inactive
                            </span>

                        <?php else: ?>

                            <span class="status active">
                                Active
                            </span>

                        <?php endif; ?>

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