<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $company_name = trim($_POST["company_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $hr_name = trim($_POST["hr_name"] ?? "");
    $hr_email = trim($_POST["hr_email"] ?? "");
    $hr_phone = trim($_POST["hr_phone"] ?? "");

    if ($company_name === "") {
        $message = "Company name is required.";
    } elseif ($hr_email !== "" &&
              !filter_var($hr_email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid HR email.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO companies
            (company_name, description, location, hr_name, hr_email, hr_phone)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $company_name,
            $description,
            $location,
            $hr_name,
            $hr_email,
            $hr_phone
        );

        if ($stmt->execute()) {
            header("Location: companies.php");
            exit;
        } else {
            $message = "Unable to add company.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Company</title>
</head>
<body>

<h1>Add Company</h1>

<p style="color:red;">
    <?= htmlspecialchars($message) ?>
</p>

<form method="POST">
    <label>Company Name *</label><br>
    <input type="text" name="company_name" required><br><br>

    <label>Description</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Location</label><br>
    <input type="text" name="location"><br><br>

    <label>HR Name</label><br>
    <input type="text" name="hr_name"><br><br>

    <label>HR Email</label><br>
    <input type="email" name="hr_email"><br><br>

    <label>HR Phone</label><br>
    <input type="text" name="hr_phone"><br><br>

    <button type="submit">Save Company</button>
</form>

<p><a href="companies.php">Back to Companies</a></p>

</body>
</html>