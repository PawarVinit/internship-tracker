<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
</head>
<body>

<h1>CareerTrack Admin Dashboard</h1>

<p>Welcome, Admin!</p>

<ul>
    <li><a href="companies.php">Manage Companies</a></li>
    <li><a href="add-company.php">Add Company</a></li>
    <li><a href="jobs.php">Manage Jobs & Internships</a></li>
    <li><a href="add-job.php">Add New Job</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>