
<?php
session_start();
require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $name === "" || $email === "" || $phone === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        $message = "Enter valid details. Password must be at least 8 characters.";
    } else {
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "This email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, phone, password)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssss", $name, $email, $phone, $hash
            );

            if ($stmt->execute()) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $message = "Registration failed. Please try again.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration | CareerTrack</title>
</head>
<body>
    <h2>CareerTrack - Student Registration</h2>

    <p style="color:red;">
        <?= htmlspecialchars($message) ?>
    </p>

    <form method="POST">
        <label>Full Name</label><br>
        <input type="text" name="name" required maxlength="100"><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required maxlength="150"><br><br>

        <label>Phone</label><br>
        <input type="tel" name="phone" required maxlength="10" minlength="10"><br><br>

        <label>Password (minimum 8 characters)</label><br>
        <input type="password" name="password" minlength="8" required><br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="login.php">Login here</a></p>
</body>
</html>
