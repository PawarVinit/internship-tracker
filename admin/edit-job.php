
<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: jobs.php");
    exit;
}

$message = "";

// Fetch existing job
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();
$stmt->close();

if (!$job) {
    exit("Job not found.");
}

// Fetch companies for dropdown
$companies = $conn->query(
    "SELECT id, company_name FROM companies ORDER BY company_name"
);

if (!$companies) {
    exit("Unable to load companies.");
}

// Update job
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $company_id = filter_input(
        INPUT_POST, "company_id", FILTER_VALIDATE_INT
    );

    $job_title = trim($_POST["job_title"] ?? "");
    $job_type = $_POST["job_type"] ?? "";
    $work_mode = $_POST["work_mode"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $required_skills = trim($_POST["required_skills"] ?? "");
    $eligibility = trim($_POST["eligibility"] ?? "");
    $salary = trim($_POST["salary"] ?? "");
    $vacancies = filter_input(
        INPUT_POST, "vacancies", FILTER_VALIDATE_INT
    );
    $deadline = trim($_POST["application_deadline"] ?? "");

    $allowed_types = ["Internship", "Full-Time", "Part-Time"];
    $allowed_modes = ["On-Site", "Remote", "Hybrid"];

    if (!$company_id || $job_title === "") {
        $message = "Select a company and enter a job title.";
    } elseif (
        !in_array($job_type, $allowed_types, true) ||
        !in_array($work_mode, $allowed_modes, true)
    ) {
        $message = "Select a valid job type and work mode.";
    } elseif (!$vacancies || $vacancies < 1) {
        $message = "Vacancies must be at least 1.";
    } elseif (
        $deadline !== "" &&
        (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline) ||
            !checkdate(
                (int)substr($deadline, 5, 2),
                (int)substr($deadline, 8, 2),
                (int)substr($deadline, 0, 4)
            )
        )
    ) {
        $message = "Enter a valid application deadline.";
    } else {
        // Verify company exists
        $check = $conn->prepare(
            "SELECT id FROM companies WHERE id = ?"
        );
        $check->bind_param("i", $company_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$exists) {
            $message = "Selected company does not exist.";
        } else {
            $deadline_value = ($deadline === "")
                ? null : $deadline;

            $stmt = $conn->prepare(
                "UPDATE jobs SET
                    company_id = ?,
                    job_title = ?,
                    job_type = ?,
                    work_mode = ?,
                    description = ?,
                    required_skills = ?,
                    eligibility = ?,
                    salary = ?,
                    vacancies = ?,
                    application_deadline = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "isssssssisi",
                $company_id,
                $job_title,
                $job_type,
                $work_mode,
                $description,
                $required_skills,
                $eligibility,
                $salary,
                $vacancies,
                $deadline_value,
                $id
            );

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: jobs.php?updated=1");
                exit;
            } else {
                $message = "Unable to update job details.";
                $stmt->close();
            }
        }
    }

    // Preserve form values if validation fails
    $job["company_id"] = $company_id;
    $job["job_title"] = $job_title;
    $job["job_type"] = $job_type;
    $job["work_mode"] = $work_mode;
    $job["description"] = $description;
    $job["required_skills"] = $required_skills;
    $job["eligibility"] = $eligibility;
    $job["salary"] = $salary;
    $job["vacancies"] = $vacancies ?: 1;
    $job["application_deadline"] = $deadline;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Job | CareerTrack</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 14px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 90px;
        }

        button {
            margin-top: 20px;
            padding: 12px 18px;
            background: #087f5b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .error {
            color: #c62828;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Job / Internship</h1>

    <p class="error">
        <?= htmlspecialchars($message) ?>
    </p>

    <form method="POST">
        <label>Company *</label>
        <select name="company_id" required>
            <?php while ($company = $companies->fetch_assoc()) { ?>
                <option
                    value="<?= (int)$company["id"] ?>"
                    <?= (int)$job["company_id"] === (int)$company["id"]
                        ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($company["company_name"]) ?>
                </option>
            <?php } ?>
        </select>

        <label>Job Title *</label>
        <input type="text" name="job_title"
            value="<?= htmlspecialchars($job["job_title"]) ?>"
            required>

        <label>Job Type *</label>
        <select name="job_type" required>
            <?php foreach (
                ["Internship", "Full-Time", "Part-Time"] as $type
            ) { ?>
                <option value="<?= $type ?>"
                    <?= $job["job_type"] === $type ? "selected" : "" ?>>
                    <?= $type ?>
                </option>
            <?php } ?>
        </select>

        <label>Work Mode *</label>
        <select name="work_mode" required>
            <?php foreach (
                ["On-Site", "Remote", "Hybrid"] as $mode
            ) { ?>
                <option value="<?= $mode ?>"
                    <?= $job["work_mode"] === $mode ? "selected" : "" ?>>
                    <?= $mode ?>
                </option>
            <?php } ?>
        </select>

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($job["description"] ?? "") ?></textarea>

        <label>Required Skills</label>
        <textarea name="required_skills"><?= htmlspecialchars($job["required_skills"] ?? "") ?></textarea>

        <label>Eligibility</label>
        <input type="text" name="eligibility"
            value="<?= htmlspecialchars($job["eligibility"] ?? "") ?>">

        <label>Salary / Stipend</label>
        <input type="text" name="salary"
            value="<?= htmlspecialchars($job["salary"] ?? "") ?>">

        <label>Vacancies *</label>
        <input type="number" name="vacancies" min="1"
            value="<?= (int)$job["vacancies"] ?>" required>

        <label>Application Deadline</label>
        <input type="date" name="application_deadline"
            value="<?= htmlspecialchars($job["application_deadline"] ?? "") ?>">

        <button type="submit">Update Job</button>
        <a href="jobs.php">Cancel</a>
    </form>
</div>

</body>
</html>
