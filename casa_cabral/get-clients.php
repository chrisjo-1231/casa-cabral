<?php
include 'db_connect.php';

// Get distinct usernames who have sent messages
$result = $conn->query("SELECT DISTINCT username FROM messages ORDER BY username ASC");
$clients = [];
while($row = $result->fetch_assoc()) {
    $clients[] = $row['username'];
}
echo json_encode($clients);
?>
