<?php
$host = "localhost";
$user = "root";      // Default sa XAMPP
$pass = "";          // Empty password sa XAMPP
$dbname = "resort_db"; // Palitan mo ng actual database name mo

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
