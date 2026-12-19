
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$user_id = (int) $_SESSION["user_id"];

$sql = "SELECT
            a.id AS application_id,
            a.cover_letter,
            a.status,
            a.applied_at,
            j.job_title,
            j.job_type,
            j.work_mode,
            j.salary,
            c.company_name
        FROM applications a
        INNER JOIN jobs j ON a.job_id = j.id
        INNER JOIN companies c ON j.company_id = c.id
        WHERE a.user_id = ?
        ORDER BY a.applied_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Applications | CareerTrack</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            color: #243047;
        }

        header {
            background: #173b70;
            color: white;
            padding: 20px 7%;
        }

        header h1 {
            margin: 0 0 12px;
        }

        nav a {
            color: white;
            margin-right: 18px;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 18px;
        }

        .application-card {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .application-card h2 {
            margin-top: 0;
            color: #173b70;
        }

        .detail {
            margin: 9px 0;
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #e8eef8;
            color: #173b70;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
        }

        .btn {
            display: inline-block;
            background: #173b70;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 12px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #657087;
        }
    </style>
</head>

<body>

<header>
    <h1>CareerTrack</h1>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="jobs.php">Find Jobs</a>
        <a href="my-applications.php">My Applications</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h1>My Applications</h1>
    <p>Track the jobs and internships you have applied for.</p>

    <?php if (isset($_GET["success"])): ?>
        <p style="color: green;">
            Your application was submitted successfully!
        </p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($application = $result->fetch_assoc()): ?>

            <div class="application-card">

                <h2>
                    <?= htmlspecialchars($application["job_title"]) ?>
                </h2>

                <p class="detail">
                    <strong>Company:</strong>
                    <?= htmlspecialchars($application["company_name"]) ?>
                </p>

                <p class="detail">
                    <strong>Job Type:</strong>
                    <?= htmlspecialchars($application["job_type"]) ?>
                </p>

                <p class="detail">
                    <strong>Work Mode:</strong>
                    <?= htmlspecialchars($application["work_mode"]) ?>
                </p>

                <p class="detail">
                    <strong>Salary / Stipend:</strong>
                    <?= htmlspecialchars($application["salary"] ?: "Not specified") ?>
                </p>

                <p class="detail">
                    <strong>Applied On:</strong>
                    <?= htmlspecialchars($application["applied_at"]) ?>
                </p>

                <p class="detail">
                    <strong>Application Status:</strong>
                    <span class="status">
                        <?= htmlspecialchars($application["status"]) ?>
                    </span>
                </p>

                <?php if (!empty($application["cover_letter"])): ?>
                    <details>
                        <summary>View Cover Letter</summary>
                        <p>
                            <?= nl2br(htmlspecialchars($application["cover_letter"])) ?>
                        </p>
                    </details>
                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <h2>No Applications Yet</h2>
            <p>You have not applied for any jobs or internships.</p>
            <a class="btn" href="jobs.php">Browse Opportunities</a>
        </div>

    <?php endif; ?>

</div>

<footer>
    CareerTrack — Student Job & Internship Portal
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
