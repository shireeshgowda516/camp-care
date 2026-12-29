<?php
// Local XAMPP/MAMP defaults (update these 4 values when hosting on InfinityFree)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carepulse_camp";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
