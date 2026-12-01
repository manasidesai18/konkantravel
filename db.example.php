<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "YOUR_DATABASE_NAME"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>