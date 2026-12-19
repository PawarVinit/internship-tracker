
<?php
session_start();

// Check whether the student is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Database connection
require_once "../config/db.php";

$message = "";

// Allow applications only through POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jobs.php");
    exit;
}

// Get student and job details
$user_id = (int) $_SESSION["user_id"];
$job_id = filter_input(INPUT_POST, "job_id", FILTER_VALIDATE_INT);
$cover_letter = trim($_POST["cover_letter"] ?? "");

// Validate job ID
if (!$job_id || $job_id < 1) {
    exit("Invalid job selected. Please return to the jobs page.");
}

// Check whether the job exists
$check_job = $conn->prepare(
    "SELECT id FROM jobs WHERE id = ?"
);
$check_job->bind_param("i", $job_id);
$check_job->execute();

$job_result = $check_job->get_result();
$job = $job_result->fetch_assoc();

$check_job->close();

if (!$job) {
    exit("Job not found. Please select a valid job.");
}

// Insert the application
$stmt = $conn->prepare(
    "INSERT INTO applications (user_id, job_id, cover_letter)
     VALUES (?, ?, ?)"
);

$stmt->bind_param(
    "iis",
    $user_id,
    $job_id,
    $cover_letter
);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: my-applications.php?success=1");
    exit;
}

// Handle duplicate applications
$error_code = $stmt->errno;
$stmt->close();

if ($error_code === 1062) {
    header("Location: jobs.php?error=already_applied");
    exit;
}

// Handle other database errors
http_response_code(500);
echo "Unable to submit your application. Please try again.";
?>
