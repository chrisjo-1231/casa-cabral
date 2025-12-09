<?php
session_start();

// CHECK IF USER IS LOGGED IN
if (!isset($_SESSION['username'])) {
    echo "<script>alert('You must log in first.'); window.location='login.php';</script>";
    exit();
}

$usernameLogged = $_SESSION['username']; // Logged-in username

// DATABASE CONNECTION
$hostname = "localhost";
$db_user = "root";
$db_pass = "";
$database = "resort_db";

$conn = new mysqli($hostname, $db_user, $db_pass, $database);

// Check DB connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = false;

// FORM SUBMITTED?
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $checkin  = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $guests   = $_POST['guests'] ?? '';

    // BASIC VALIDATION
    if ($checkin === "" || $checkout === "" || $guests === "") {
        echo "<script>alert('All fields are required.');</script>";
    } 
    elseif ($checkin > $checkout) {
        echo "<script>alert('Check-out date must be AFTER check-in date.');</script>";
    }
    else {

        // CHECK FOR DUPLICATE / OVERLAPPING RESERVATION
        $checkOverlap = $conn->prepare("
            SELECT * FROM reservations
            WHERE (checkin <= ? AND checkout >= ?)
        ");
        $checkOverlap->bind_param("ss", $checkout, $checkin);
        $checkOverlap->execute();
        $overlapResult = $checkOverlap->get_result();

        if ($overlapResult->num_rows > 0) {
            echo "<script>alert('Schedule already taken. Please choose another date.');</script>";
        } else {

            // INSERT QUERY (with username)
            $sql = "INSERT INTO reservations (username, checkin, checkout, guests)
                    VALUES (?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $usernameLogged, $checkin, $checkout, $guests);

            if ($stmt->execute()) {
                $success = true;
            } else {
                echo "<script>alert('Database Error: " . $stmt->error . "');</script>";
            }

            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Book Reservation</title>

    <style>
        body {
            background: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        form {
            padding: 40px;
            max-width: 400px;
            margin: 100px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 40px rgba(0,0,0,0.1);
        }
        form div {
            margin-bottom: 15px;
        }
        label {
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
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

<?php if ($success): ?>
<script>
    alert("Reservation booked successfully!");
    window.location = 'dashboard.php'; // redirect optional
</script>
<?php endif; ?>

<form action="" method="POST">
    <h2>Book a Reservation</h2>

    <div>
        <label for="checkin">Check-In Date</label>
        <input type="date" id="checkin" name="checkin" required>
    </div>

    <div>
        <label for="checkout">Check-Out Date</label>
        <input type="date" id="checkout" name="checkout" required>
    </div>

    <div>
        <label for="guests">Number of Guests</label>
        <input type="number" id="guests" name="guests" min="1" required>
    </div>

    <button type="submit">Book Now</button>
</form>

</body>
</html>
