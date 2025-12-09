<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Kunin ang username mula sa session
$currentUser = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Chat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .chat-container {
            width: 100%;
            height: calc(100vh - 120px);
            background: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            margin-top: 10px;
        }

        .chat-header {
            padding: 15px;
            background: #0084ff;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 18px;
        }

        #chatBox {
            flex: 1;
            padding: 15px;
            background: #e5ddd5;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* Base bubble */
        .msg {
            max-width: 70%;
            padding: 12px 16px;
            font-size: 14px;
            line-height: 1.4;
            position: relative;
            display: inline-block;
        }

        /* Client bubble (blue, right) */
        .msg-client {
            background: #0084ff;
            color: white;
            align-self: flex-end;
            border-radius: 18px 18px 0 18px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .msg-client::after {
            content: "";
            position: absolute;
            right: -8px;
            bottom: 0;
            width: 0;
            height: 0;
            border-top: 12px solid #0084ff;
            border-left: 8px solid transparent;
        }

        /* Admin bubble (white, left) */
        .msg-admin {
            background: #ffffff;
            color: black;
            border: 1px solid #ddd;
            align-self: flex-start;
            border-radius: 18px 18px 18px 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .msg-admin::after {
            content: "";
            position: absolute;
            left: -8px;
            bottom: 0;
            width: 0;
            height: 0;
            border-top: 12px solid #fff;
            border-right: 8px solid transparent;
        }

        .timestamp {
            font-size: 10px;
            color: #555;
            margin-top: 3px;
            text-align: right;
            width: 100%;
            padding-right: 5px;
        }

        /* Message input area */
        .chat-input {
            display: flex;
            padding: 10px;
            background: #f0f2f5;
            border-top: 1px solid #ddd;
        }

        .chat-input input {
            flex: 1;
            padding: 12px;
            border-radius: 25px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        .chat-input button {
            margin-left: 10px;
            padding: 12px 20px;
            border: none;
            background: #0084ff;
            color: white;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .chat-input button:hover {
            background: #006bbd;
        }

        /* Navbar adjustments */
        .navbar-brand img {
            border-radius: 50%;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light p-3">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <img src="logo.jpg" alt="Logo" width="80" height="80">
            <h5 class="ms-2 mt-2">Casa Cabral</h5>
        </a>
    </div>
</nav>

<!-- FULL PAGE CHAT -->
<div class="container-fluid px-4">
    <div class="chat-container">

        <div class="chat-header">Client Chat (<?= htmlspecialchars($currentUser) ?>)</div>

        <div id="chatBox"></div>

        <div class="chat-input">
            <input type="text" id="message" placeholder="Type a message...">
            <button onclick="sendMessage()">Send</button>
        </div>

    </div>
</div>

<script>
let currentUser = "<?= $currentUser ?>";

function loadMessages() {
    fetch("load_message.php?username=" + encodeURIComponent(currentUser))
        .then(res => res.json())
        .then(messages => {
            let chatBox = document.getElementById("chatBox");
            chatBox.innerHTML = "";
            messages.forEach(msg => {
                let msgDiv = document.createElement("div");
                msgDiv.className = "msg " + (msg.sender === "admin" ? "msg-admin" : "msg-client");
                msgDiv.innerHTML = `${msg.message}<div class="timestamp">${msg.time}</div>`;
                chatBox.appendChild(msgDiv);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

// Auto load messages every 2 seconds
setInterval(loadMessages, 2000);
loadMessages();

function sendMessage() {
    let msg = document.getElementById("message").value.trim();
    if (msg === "") return;

    fetch("send_message.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "sender=client&username=" + encodeURIComponent(currentUser) + "&message=" + encodeURIComponent(msg)
    }).then(() => {
        document.getElementById("message").value = "";
        loadMessages();
    });
}
</script>

</body>
</html>
