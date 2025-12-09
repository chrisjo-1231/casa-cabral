<?php
// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "resort_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all reservations
$result = $conn->query("SELECT * FROM reservations ORDER BY checkin ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Booked Schedules</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f8f8f8;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        h1 {
            text-align: center;
            margin: 30px 0;
            font-weight: 600;
            color: #333;
        }

        .notes-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }

        .note {
            width: 250px;
            background: #fff9c4;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: rotate(-2deg);
            transition: 0.3s;
            position: relative;
        }

        .note:before {
            content: "";
            width: 40px;
            height: 15px;
            background: rgba(255,0,0,0.45);
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%) rotate(-5deg);
        }

        .note:hover {
            transform: scale(1.03) rotate(0deg);
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }

        .note p {
            margin: 5px 0;
            color: #444;
        }

        .note strong {
            color: #000;
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <img src="logo.jpg" alt="Logo" width="100" height="100">
            <h5 class="d-inline-block">Casa Cabral</h5>
        </a>
    </div>
</nav>

<h1>Booked Schedules</h1>

<div class="notes-container">

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="note">
            <p><strong>Booked by:</strong> <?= $row['username'] ?></p>
            <p><strong>Check-in:</strong> <?= $row['checkin'] ?></p>
            <p><strong>Check-out:</strong> <?= $row['checkout'] ?></p>
            <p><strong>Guests:</strong> <?= $row['guests'] ?></p>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>
`