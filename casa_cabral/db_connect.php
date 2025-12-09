<?php
$host = "localhost";
$user = "root";
$pass = ""; // leave blank if XAMPP
$dbname = "resort_db"; // palitan mo kung iba ang database name mo

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
