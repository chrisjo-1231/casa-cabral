<?php
session_start();

if (!isset($_POST['message']) || !isset($_POST['username']) || !isset($_POST['sender'])) {
    http_response_code(400);
    exit;
}

$sender   = $_POST['sender'];    // "admin" or "client"
$username = $_POST['username'];  // current user
$message  = $_POST['message'];

$host = "localhost";
$user = "root";
$pass = ""; // leave blank if XAMPP
$dbname = "resort_db"; // palitan mo kung iba ang database name mo

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("INSERT INTO messages (sender, username, message, time) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$sender, $username, $message]);

    echo "success";

} catch(PDOException $e) {
    http_response_code(500);
    echo "error";
}
