
<?php
session_start();

require_once "../config/db.php";

// Search and filter inputs
$search = trim($_GET["search"] ?? "");
$job_type = $_GET["job_type"] ?? "";

$allowed_types = ["Internship", "Full-Time", "Part-Time"];

if (!in_array($job_type, $allowed_types, true)) {
    $job_type = "";
}

// Fetch jobs and company names
$sql = "SELECT jobs.*, companies.company_name, companies.location AS company_location
        FROM jobs
        INNER JOIN companies ON jobs.company_id = companies.id
        WHERE (
            jobs.job_title LIKE ?
            OR companies.company_name LIKE ?
        )";

$search_term = "%" . $search . "%";

if ($job_type !== "") {
    $sql .= " AND jobs.job_type = ?";
}

$sql .= " ORDER BY jobs.created_at DESC";

$stmt = $conn->prepare($sql);

if ($job_type !== "") {
    $stmt->bind_param("sss", $search_term, $search_term, $job_type);
} else {
    $stmt->bind_param("ss", $search_term, $search_term);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Find Jobs | CareerTrack</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #243b55;
        }

        header {
            background: #243b55;
            color: white;
            padding: 20px 6%;
        }

        header h1 {
            margin: 0;
        }

        nav {
            margin-top: 12px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .search-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        input, select, textarea {
            padding: 11px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: inherit;
        }

        button {
            padding: 11px 18px;
            background: #075fc7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }

        .reset-link {
            margin-left: 10px;
            color: #075fc7;
        }

        .job-card {
            background: white;
            padding: 22px;
            margin-bottom: 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #00000010;
        }

        .job-card h2 {
            margin-top: 0;
            color: #243b55;
        }

        .tag {
            display: inline-block;
            background: #e8f0fe;
            color: #075fc7;
            padding: 6px 10px;
            border-radius: 15px;
            margin: 0 5px 5px 0;
            font-size: 13px;
        }

        .apply-btn {
            display: inline-block;
            margin-top: 10px;
            background: #087f5b;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .cover-letter {
            display: block;
            width: 100%;
            max-width: 550px;
            margin-top: 10px;
            resize: vertical;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .message {
            padding: 12px;
            background: #fff3cd;
            color: #664d03;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #667085;
        }

        @media (max-width: 600px) {
            .search-box input,
            .search-box select {
                display: block;
                width: 100%;
            }

            nav a {
                display: inline-block;
                margin: 8px 12px 0 0;
            }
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

    <h1>Find Jobs &amp; Internships</h1>
    <p>Discover opportunities that match your career goals.</p>

    <?php if (isset($_GET["error"]) &&
              $_GET["error"] === "already_applied") { ?>
        <div class="message">
            You have already applied for this job.
        </div>
    <?php } ?>

    <form method="GET" action="jobs.php" class="search-box">

        <input
            type="text"
            name="search"
            placeholder="Search job or company"
            value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>"
        >

        <select name="job_type">
            <option value="">All Job Types</option>

            <?php foreach ($allowed_types as $type) { ?>
                <option
                    value="<?= htmlspecialchars($type, ENT_QUOTES, "UTF-8") ?>"
                    <?= $job_type === $type ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($type, ENT_QUOTES, "UTF-8") ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Search</button>
        <a class="reset-link" href="jobs.php">Reset</a>

    </form>

    <h2>Available Opportunities</h2>

    <?php if ($result->num_rows > 0) { ?>

        <?php while ($job = $result->fetch_assoc()) { ?>

            <div class="job-card">

                <h2>
                    <?= htmlspecialchars($job["job_title"], ENT_QUOTES, "UTF-8") ?>
                </h2>

                <p>
                    <strong>Company:</strong>
                    <?= htmlspecialchars($job["company_name"], ENT_QUOTES, "UTF-8") ?>
                </p>

                <span class="tag">
                    <?= htmlspecialchars($job["job_type"], ENT_QUOTES, "UTF-8") ?>
                </span>

                <span class="tag">
                    <?= htmlspecialchars($job["work_mode"], ENT_QUOTES, "UTF-8") ?>
                </span>

                <p>
                    <strong>Location:</strong>
                    <?= htmlspecialchars(
                        $job["company_location"] ?: "Not specified",
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Salary / Stipend:</strong>
                    <?= htmlspecialchars(
                        $job["salary"] ?: "Not specified",
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Required Skills:</strong><br>
                    <?= nl2br(htmlspecialchars(
                        $job["required_skills"] ?: "Not specified",
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?>
                </p>

                <p>
                    <strong>Description:</strong><br>
                    <?= nl2br(htmlspecialchars(
                        $job["description"] ?: "No description available.",
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?>
                </p>

                <p>
                    <strong>Eligibility:</strong>
                    <?= htmlspecialchars(
                        $job["eligibility"] ?: "Not specified",
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Application Deadline:</strong>
                    <?= htmlspecialchars(
                        $job["application_deadline"] ?: "Not specified",
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <!-- Application form: POST method -->
                <form action="apply-job.php" method="POST">

                    <input
                        type="hidden"
                        name="job_id"
                        value="<?= (int) $job["id"] ?>"
                    >

                    <label for="cover_letter_<?= (int) $job["id"] ?>">
                        <strong>Cover Letter (optional)</strong>
                    </label>

                    <textarea
                        class="cover-letter"
                        id="cover_letter_<?= (int) $job["id"] ?>"
                        name="cover_letter"
                        rows="4"
                        maxlength="5000"
                        placeholder="Explain why you are suitable for this opportunity."
                    ></textarea>

                    <button type="submit" class="apply-btn">
                        Apply Now
                    </button>

                </form>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">
            <h3>No jobs found</h3>
            <p>Try another keyword or select a different job type.</p>
        </div>

    <?php } ?>

</div>

<footer>
    CareerTrack &mdash; Student Job &amp; Internship Portal
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
