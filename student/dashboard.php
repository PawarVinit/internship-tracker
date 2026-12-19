
<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard | CareerTrack</title>
</head>
<body>
    <h1>Welcome to CareerTrack!</h1>

    <h3>
        Hello,
        <?= htmlspecialchars($_SESSION["student_name"]) ?>!
    </h3>

    <p>You are successfully logged in.</p>

    <p>Student ID: <?= (int) $_SESSION["student_id"] ?></p>

    
    <a href="my-applications.php">My Applications</a>
    <a href="jobs.php">Find Jobs & Internships</a>
    <a href="logout.php">Logout</a>
</body>
</html>
