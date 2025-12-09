<?php
$conn = mysqli_connect("localhost", "root", "", "resort_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get all client usernames with latest message
$sql = "
    SELECT username,
           MAX(time) AS last_time,
           (SELECT message 
            FROM messages m2 
            WHERE m2.username = m1.username 
            ORDER BY time DESC LIMIT 1) AS last_message,
           SUM(CASE WHEN seen = 0 AND sender = 'client' THEN 1 ELSE 0 END) AS unread
    FROM messages m1
    GROUP BY username
    ORDER BY last_time DESC
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inbox</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .inbox-container {
            width: 400px;
            margin: auto;
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .user-item {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            color: black;
        }
        .user-item:hover {
            background: #f0f0f0;
        }
        .name {
            font-weight: bold;
        }
        .last-message {
            font-size: 13px;
            color: #666;
            margin-top: 3px;
        }
        .unread {
            background: red;
            color: white;
            padding: 3px 8px;
            border-radius: 50%;
            font-size: 12px;
            min-width: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="inbox-container">
    <h2>Inbox</h2>

    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <?php $username = htmlspecialchars($row['username']); ?>
        <a href="admin-message.php?user=<?php echo $username; ?>" class="user-item">
            <div>
                <div class="name"><?php echo $username; ?></div>
                <div class="last-message">
                    <?php 
                        $msg = htmlspecialchars($row['last_message']);
                        echo strlen($msg) > 30 ? substr($msg,0,30)."..." : $msg;
                    ?>
                </div>
            </div>

            <?php if ($row['unread'] > 0): ?>
                <div class="unread"><?php echo $row['unread']; ?></div>
            <?php endif; ?>
        </a>
    <?php endwhile; ?>

</div>

</body>
</html>
