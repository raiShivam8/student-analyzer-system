<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/nav.css">
</head>
<body>

<nav class="navbar">

    <!-- Left -->
    <div class="nav-left">

        <div class="logo">
            🎓 Student Analyze
        </div>

    </div>

    <!-- Right -->
    <div class="nav-right">

        <div class="welcome-box">

            <span class="welcome-text">
                Welcome,
            </span>

            <span class="user-name">
                <?= $_SESSION['name'] ?? 'Guest'; ?>
            </span>

        </div>

    </div>

</nav>

</body>
</html>