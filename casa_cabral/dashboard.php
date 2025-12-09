<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$currentUser = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
        }

        .dashboard {
            text-align: center;
            padding: 40px;
            max-width: 400px;
            margin: 100px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 15px;
            color: #333;
        }

        button {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-book { background: #3498db; color: white; }
        .btn-book:hover { background: #2980b9; }

        .btn-message { background: #e67e22; color: white; }
        .btn-message:hover { background: #d35400; }

        .btn-schedule { background: #2ecc71; color: white; }
        .btn-schedule:hover { background: #27ae60; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php">
            <img src="logo.jpg" alt="Logo" width="100" height="100" class="d-inline-block align-text-right">
            <h5 class="d-inline-block">Casa Cabral</h5>
        </a>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
        </ul>
        </div>
        </div>
    </div>
</nav>

<div class="dashboard">
    <h2>Dashboard</h2>

    <!-- ADD THIS LINE -->
    <h4 style="color:#555;">Hi, <?php echo htmlspecialchars($currentUser); ?>!</h4>

    <button class="btn-book" onclick="goBook()">Book</button>
    <button class="btn-message" onclick="goMessage()">Message</button>
    <button class="btn-schedule" onclick="goSchedule()">Schedule</button>
</div>

<script>
    function goBook() {
        window.location.href = "book.php";
    }
    function goMessage() {
        window.location.href = "client-message.php";
    }
    function goSchedule() {
        window.location.href = "schedule.php";
    }
</script>

</body>
</html>
