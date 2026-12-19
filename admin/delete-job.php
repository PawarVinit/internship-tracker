
<?php
session_start();

// Check admin authentication
if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

// Allow deletion only through POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jobs.php");
    exit;
}

// Validate job ID
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: jobs.php?error=invalid");
    exit;
}

// Delete the selected job
$stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $deleted = $stmt->affected_rows;
    $stmt->close();

    if ($deleted > 0) {
        header("Location: jobs.php?deleted=1");
    } else {
        header("Location: jobs.php?error=notfound");
    }
    exit;
}

$stmt->close();
header("Location: jobs.php?error=deletefailed");
exit;
?>
