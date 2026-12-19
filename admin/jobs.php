
<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

// Fetch jobs along with their company names
$sql = "SELECT jobs.*, companies.company_name
        FROM jobs
        INNER JOIN companies
        ON jobs.company_id = companies.id
        ORDER BY jobs.id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error loading jobs.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Jobs | CareerTrack</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
        }

        h1 {
            color: #243b55;
        }

        .links {
            margin: 20px 0;
        }

        a {
            text-decoration: none;
            margin-right: 10px;
        }

        .add-btn {
            background: #075fc7;
            color: white;
            padding: 10px 14px;
            border-radius: 4px;
        }

        .table-container {
            overflow-x: auto;
            background: white;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #243b55;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        .edit-btn {
            display: inline-block;
            background: #087f5b;
            color: white;
            padding: 7px 10px;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 7px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .message {
            color: #087f5b;
        }
    </style>
</head>

<body>

<h1>Manage Jobs & Internships</h1>

<div class="links">
    <a href="dashboard.php">Dashboard</a>
    <a href="companies.php">Manage Companies</a>
    <a href="add-job.php" class="add-btn">+ Add Job</a>
    <a href="logout.php">Logout</a>
</div>

<?php if (isset($_GET["added"])) { ?>
    <p class="message">Job added successfully!</p>
<?php } ?>

<?php if (isset($_GET["updated"])) { ?>
    <p class="message">Job updated successfully!</p>
<?php } ?>


<?php if (isset($_GET["deleted"])) { ?>
    <p class="message">Job deleted successfully!</p>
<?php } ?>

<?php if (isset($_GET["error"])) { ?>
    <p style="color:red;">Unable to complete the requested action.</p>
<?php } ?>


<div class="table-container">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Job Title</th>
            <th>Company</th>
            <th>Job Type</th>
            <th>Work Mode</th>
            <th>Salary / Stipend</th>
            <th>Vacancies</th>
            <th>Deadline</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    <?php if ($result->num_rows > 0) { ?>

        <?php while ($job = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= (int)$job["id"] ?></td>

            <td>
                <?= htmlspecialchars($job["job_title"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($job["company_name"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($job["job_type"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($job["work_mode"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($job["salary"] ?? "") ?>
            </td>

            <td>
                <?= (int)$job["vacancies"] ?>
            </td>

            <td>
                <?= htmlspecialchars($job["application_deadline"] ?? "Not specified") ?>
            </td>

            <td>
                <a class="edit-btn"
                   href="edit-job.php?id=<?= (int)$job["id"] ?>">
                    Edit
                </a>

                <form method="POST"
                      action="delete-job.php"
                      onsubmit="return confirm('Are you sure you want to delete this job?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$job["id"] ?>">

                    <button type="submit" class="delete-btn">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        <?php } ?>

    <?php } else { ?>
        <tr>
            <td colspan="9" style="text-align:center;">
                No jobs found. Click Add Job to create your first listing.
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

</body>
</html>
