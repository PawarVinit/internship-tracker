
<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

if (!isset($_GET["id"]) ||
    !filter_var($_GET["id"], FILTER_VALIDATE_INT) ||
    (int)$_GET["id"] < 1) {
    header("Location: companies.php");
    exit;
}

$id = (int)$_GET["id"];
$message = "";

// Fetch existing company details
$stmt = $conn->prepare(
    "SELECT * FROM companies WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();
$stmt->close();

if (!$company) {
    exit("Company not found.");
}

// Update company details
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $company_name = trim($_POST["company_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $hr_name = trim($_POST["hr_name"] ?? "");
    $hr_email = trim($_POST["hr_email"] ?? "");
    $hr_phone = trim($_POST["hr_phone"] ?? "");

    if ($company_name === "") {
        $message = "Company name is required.";
    } elseif (
        $hr_email !== "" &&
        !filter_var($hr_email, FILTER_VALIDATE_EMAIL)
    ) {
        $message = "Enter a valid HR email address.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE companies
             SET company_name = ?,
                 description = ?,
                 location = ?,
                 hr_name = ?,
                 hr_email = ?,
                 hr_phone = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssssi",
            $company_name,
            $description,
            $location,
            $hr_name,
            $hr_email,
            $hr_phone,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: companies.php?updated=1");
            exit;
        } else {
            $message = "Unable to update company details.";
            $stmt->close();
        }
    }

    // Keep entered values if validation fails
    $company["company_name"] = $company_name;
    $company["description"] = $description;
    $company["location"] = $location;
    $company["hr_name"] = $hr_name;
    $company["hr_email"] = $hr_email;
    $company["hr_phone"] = $hr_phone;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Company | CareerTrack</title>
</head>
<body>

<h1>Update Company Details</h1>

<p style="color:red;">
    <?= htmlspecialchars($message) ?>
</p>

<form method="POST">
    <label>Company Name *</label><br>
    <input type="text" name="company_name"
        value="<?= htmlspecialchars($company["company_name"]) ?>"
        required><br><br>

    <label>Description</label><br>
    <textarea name="description"><?= htmlspecialchars($company["description"] ?? "") ?></textarea><br><br>

    <label>Location</label><br>
    <input type="text" name="location"
        value="<?= htmlspecialchars($company["location"] ?? "") ?>"><br><br>

    <label>HR Name</label><br>
    <input type="text" name="hr_name"
        value="<?= htmlspecialchars($company["hr_name"] ?? "") ?>"><br><br>

    <label>HR Email</label><br>
    <input type="email" name="hr_email"
        value="<?= htmlspecialchars($company["hr_email"] ?? "") ?>"><br><br>

    <label>HR Phone</label><br>
    <input type="text" name="hr_phone"
        value="<?= htmlspecialchars($company["hr_phone"] ?? "") ?>"><br><br>

    <button type="submit">Update Company</button>
    <a href="companies.php">Cancel</a>
</form>

</body>
</html>
