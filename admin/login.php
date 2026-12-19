
<?php
session_start();

// Default admin credentials
$admin_username = "admin";
$admin_password = "admin@1234";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $username === $admin_username &&
        $password === $admin_password
    ) {
        session_regenerate_id(true);

        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_name"] = "Admin";

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Internship Tracker</title>
</head>
<body>

    <h2>Admin Login</h2>

    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>

    <form method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
