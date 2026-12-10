<?php
// DBConn.php - Database Connection File
// Include this file in all scripts that need database access

$host     = "db";
$username = "root";
$password = "StrongRootPassword123!";
$database = "ClothingStore";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("<p style='color:red; font-family:Arial;'>
        <strong>Connection Failed:</strong> " . mysqli_connect_error() . "
    </p>");
}
?>
