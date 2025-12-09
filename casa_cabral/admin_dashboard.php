<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f4f4;
            font-family: Arial, sans-serif;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .dashboard-box {
             text-align: center;
            padding-top: 150px;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            color: black;
            border-radius: 10px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.1)
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .btn {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            color: white;
        }

        .btn-reservation {
            background: #27ae60;
        }
        .btn-reservation:hover {
            background: #1e8c4d;
        }

        .btn-inbox {
            background: #3498db;
        }
        .btn-inbox:hover {
            background: #2179b5;
        }
    </style>
</head>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php">
            <img src="logo.jpg" alt="Logo" width="100" height="100" class="d-inline-block align-text-right">
            <h5 class="d-inline-block">Casa Cabral</h5>
        </a>
    </div>
</nav>
    <div class="dashboard-box">
        <h2>Admin Dashboard</h2>

        <button class="btn btn-reservation" onclick="goReserve()">
            Reservation
        </button>

        <button class="btn btn-inbox" onclick="goInbox()">
            Inbox
        </button>
    </div>

    <script>
        function goReserve() {
            window.location.href = "schedule.php";
        }
        function goInbox() {
            window.location.href = "inbox.php";
        }
    </script>

</body>
</html>
