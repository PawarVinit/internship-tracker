<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "careertrack"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>