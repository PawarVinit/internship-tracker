
<?php
session_start();
require_once "../config/db.php";

$message = "";

// Show registration success message
if (isset($_GET["registered"])) {
    $message = "Registration successful! Please log in.";
}

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Find student by email
    $stmt = $conn->prepare(
        "SELECT id, name, password
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($id, $name, $hash);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hash)) {

            // Regenerate session ID for security
            session_regenerate_id(true);

            // Store student information in session
            $_SESSION["user_id"] = (int) $id;
            $_SESSION["student_name"] = $name;

            $stmt->close();

            // Redirect to student dashboard
            header("Location: dashboard.php");
            exit;

        } else {
            $message = "Invalid email or password.";
        }

    } else {
        $message = "Invalid email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Student Login | CareerTrack</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #243b55;
        }

        .login-container {
            max-width: 400px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px #00000012;
        }

        h2 {
            text-align: center;
            color: #243b55;
        }

        label {
            display: block;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #066849;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: #c0392b;
        }

        .success {
            color: #087f5b;
        }

        p {
            text-align: center;
        }

        a {
            color: #075fc7;
        }
    </style>
</head>

<body>

<div class="login-container">

    <h2>CareerTrack - Student Login</h2>

    <?php if ($message !== ""): ?>
        <p class="message <?= isset($_GET["registered"]) ? "success" : "" ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <p>
        New student?
        <a href="register.php">Create an account</a>
    </p>

</div>

</body>
</html>
