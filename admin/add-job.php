
<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$message = "";

// Fetch companies for the dropdown
$companies = $conn->query(
    "SELECT id, company_name FROM companies ORDER BY company_name"
);

if (!$companies) {
    die("Error loading companies.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $company_id = filter_input(
        INPUT_POST,
        "company_id",
        FILTER_VALIDATE_INT
    );

    $job_title = trim($_POST["job_title"] ?? "");
    $job_type = $_POST["job_type"] ?? "";
    $work_mode = $_POST["work_mode"] ?? "On-Site";
    $description = trim($_POST["description"] ?? "");
    $required_skills = trim($_POST["required_skills"] ?? "");
    $eligibility = trim($_POST["eligibility"] ?? "");
    $salary = trim($_POST["salary"] ?? "");
    $vacancies = filter_input(
        INPUT_POST,
        "vacancies",
        FILTER_VALIDATE_INT
    );
    $deadline = trim($_POST["application_deadline"] ?? "");

    $allowed_types = ["Internship", "Full-Time", "Part-Time"];
    $allowed_modes = ["On-Site", "Remote", "Hybrid"];

    if (!$company_id || $job_title === "") {
        $message = "Please select a company and enter a job title.";
    } elseif (
        !in_array($job_type, $allowed_types, true) ||
        !in_array($work_mode, $allowed_modes, true)
    ) {
        $message = "Please select a valid job type and work mode.";
    } elseif (!$vacancies || $vacancies < 1) {
        $message = "Vacancies must be at least 1.";
    } elseif (
        $deadline !== "" &&
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)
    ) {
        $message = "Please enter a valid application deadline.";
    } else {
        // Confirm the selected company exists
        $check = $conn->prepare(
            "SELECT id FROM companies WHERE id = ?"
        );
        $check->bind_param("i", $company_id);
        $check->execute();
        $company_exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$company_exists) {
            $message = "Selected company does not exist.";
        } else {
            $deadline_value = ($deadline === "") ? null : $deadline;

            $stmt = $conn->prepare(
                "INSERT INTO jobs
                (company_id, job_title, job_type, work_mode,
                 description, required_skills, eligibility,
                 salary, vacancies, application_deadline)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isssssssis",
                $company_id,
                $job_title,
                $job_type,
                $work_mode,
                $description,
                $required_skills,
                $eligibility,
                $salary,
                $vacancies,
                $deadline_value
            );

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: jobs.php?added=1");
                exit;
            } else {
                $message = "Unable to add job. Please try again.";
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Job | CareerTrack</title>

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

        h1 {
            color: #243b55;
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
            background: #075fc7;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .message {
            color: #c62828;
        }

        .links {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add Job / Internship</h1>

    <div class="links">
        <a href="dashboard.php">Dashboard</a> |
        <a href="jobs.php">Manage Jobs</a> |
        <a href="companies.php">Manage Companies</a>
    </div>

    <p class="message">
        <?= htmlspecialchars($message) ?>
    </p>

    <?php if ($companies->num_rows === 0) { ?>

        <p>No companies found. Please add a company first.</p>
        <a href="add-company.php">Add Company</a>

    <?php } else { ?>

    <form method="POST">

        <label>Company *</label>
        <select name="company_id" required>
            <option value="">-- Select Company --</option>

            <?php while ($company = $companies->fetch_assoc()) { ?>
                <option
                    value="<?= (int)$company["id"] ?>"
                    <?= (isset($company_id) &&
                         (int)$company_id === (int)$company["id"])
                         ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($company["company_name"]) ?>
                </option>
            <?php } ?>
        </select>

        <label>Job Title *</label>
        <input type="text" name="job_title"
               value="<?= htmlspecialchars($job_title ?? "") ?>"
               required>

        <label>Job Type *</label>
        <select name="job_type" required>
            <option value="">-- Select Type --</option>
            <?php foreach (["Internship", "Full-Time", "Part-Time"] as $type) { ?>
                <option value="<?= $type ?>"
                    <?= (($job_type ?? "") === $type) ? "selected" : "" ?>>
                    <?= $type ?>
                </option>
            <?php } ?>
        </select>

        <label>Work Mode *</label>
        <select name="work_mode" required>
            <?php foreach (["On-Site", "Remote", "Hybrid"] as $mode) { ?>
                <option value="<?= $mode ?>"
                    <?= (($work_mode ?? "On-Site") === $mode) ? "selected" : "" ?>>
                    <?= $mode ?>
                </option>
            <?php } ?>
        </select>

        <label>Job Description</label>
        <textarea name="description"><?= htmlspecialchars($description ?? "") ?></textarea>

        <label>Required Skills</label>
        <textarea name="required_skills"><?= htmlspecialchars($required_skills ?? "") ?></textarea>

        <label>Eligibility / Qualification</label>
        <input type="text" name="eligibility"
               value="<?= htmlspecialchars($eligibility ?? "") ?>">

        <label>Salary / Stipend</label>
        <input type="text" name="salary"
               placeholder="Example: ₹10,000 per month"
               value="<?= htmlspecialchars($salary ?? "") ?>">

        <label>Number of Vacancies *</label>
        <input type="number" name="vacancies" min="1"
               value="<?= htmlspecialchars((string)($vacancies ?: 1)) ?>"
               required>

        <label>Application Deadline</label>
        <input type="date" name="application_deadline"
               value="<?= htmlspecialchars($deadline ?? "") ?>">

        <button type="submit">Save Job</button>

    </form>

    <?php } ?>

</div>

</body>
</html>
