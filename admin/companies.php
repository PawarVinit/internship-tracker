
<?php
session_start();

// Check admin login
if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

// Database connection
require_once "../config/db.php";

// Fetch all companies
$sql = "SELECT * FROM companies ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error loading companies.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Companies | CareerTrack</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f9;
        }

        h1 {
            color: #222;
        }

        a {
            text-decoration: none;
            color: #075fc7;
            margin-right: 10px;
        }

        .top-links {
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #243b55;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .edit-btn {
            display: inline-block;
            background-color: #087f5b;
            color: white;
            padding: 7px 12px;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .add-btn {
            display: inline-block;
            background-color: #075fc7;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 800px) {
            body {
                margin: 10px;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>
</head>

<body>

<h1>Manage Companies</h1>

<div class="top-links">
    <a href="dashboard.php">Dashboard</a>

    <a href="add-company.php" class="add-btn">
        + Add Company
    </a>

    <a href="logout.php">Logout</a>
</div>

<div class="table-container">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Company Name</th>
            <th>Location</th>
            <th>HR Name</th>
            <th>HR Email</th>
            <th>HR Phone</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result->num_rows > 0) { ?>

        <?php while ($company = $result->fetch_assoc()) { ?>

        <tr>
            <td>
                <?= (int)$company["id"] ?>
            </td>

            <td>
                <?= htmlspecialchars($company["company_name"] ?? "") ?>
            </td>

            <td>
                <?= htmlspecialchars($company["location"] ?? "") ?>
            </td>

            <td>
                <?= htmlspecialchars($company["hr_name"] ?? "") ?>
            </td>

            <td>
                <?= htmlspecialchars($company["hr_email"] ?? "") ?>
            </td>

            <td>
                <?= htmlspecialchars($company["hr_phone"] ?? "") ?>
            </td>

            <td>
                <!-- Edit Company -->
                <a
                    class="edit-btn"
                    href="edit-company.php?id=<?= (int)$company["id"] ?>"
                >
                    Edit
                </a>

                <!-- Delete Company -->
                <form
                    method="POST"
                    action="delete-company.php"
                    onsubmit="return confirm('Are you sure you want to delete this company?');"
                >
                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$company["id"] ?>"
                    >

                    <button type="submit" class="delete-btn">
                        Delete
                    </button>
                </form>
            </td>
        </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="7" class="empty-message">
                No companies found. Click Add Company to add one.
            </td>
        </tr>

    <?php } ?>

    </tbody>
</table>
</div>

</body>
</html>
    