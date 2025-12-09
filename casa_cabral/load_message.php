<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode([]);
    exit;
}

// Kunin ang username ng current user
$username = $_GET['username'] ?? $_SESSION['username'];

$host = "localhost";
$user = "root";
$pass = ""; // leave blank if XAMPP
$dbname = "resort_db"; // palitan mo kung iba ang database name mo

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT sender, message, DATE_FORMAT(time, '%Y-%m-%d %H:%i') as time FROM messages WHERE username = ? ORDER BY time ASC");
    $stmt->execute([$username]);

    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($messages);

} catch(PDOException $e) {
    echo json_encode([]);
}
