<?php
// Kunin ang username mula sa URL
$currentUser = isset($_GET['user']) ? $_GET['user'] : '';

if (empty($currentUser)) {
    echo "Please select a client from Inbox.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<title>Admin Chat - <?= htmlspecialchars($currentUser) ?></title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f0f2f5;
}

/* Full-page chat container under navbar */
.chat-container {
    width: 100%;
    height: calc(100vh - 120px);
    display: flex;
    flex-direction: column;
    background: white;
    overflow: hidden;
    margin-top: 10px;
}

.chat-header {
    background: #3498db;
    color: white;
    padding: 15px;
    font-size: 18px;
    text-align: center;
    font-weight: bold;
}

#chatBox {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #ecf0f1;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.msg {
    max-width: 70%;
    padding: 10px 14px;
    border-radius: 12px;
    font-size: 14px;
    word-wrap: break-word;
    position: relative;
}

.msg-admin {
    background: #3498db;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 0;
}

.msg-client {
    background: #ffffff;
    color: black;
    border: 1px solid #ddd;
    align-self: flex-start;
    border-bottom-left-radius: 0;
}

.timestamp {
    font-size: 10px;
    color: #666;
    margin-top: 5px;
    text-align: right;
}

.chat-input {
    padding: 10px;
    display: flex;
    background: #fff;
    border-top: 1px solid #ddd;
}

.chat-input input {
    flex: 1;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    outline: none;
    font-size: 14px;
}

.chat-input button {
    padding: 12px 18px;
    margin-left: 10px;
    background: #3498db;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

.chat-input button:hover {
    background: #2179b5;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="home.php">
            <img src="logo.jpg" alt="Logo" width="80" height="80" class="d-inline-block">
            <h5 class="ms-2 mt-2">Casa Cabral</h5>
        </a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="Inbox.php">Inbox</a>
            </li>
        </ul>
    </div>
</nav>

<!-- FULL-PAGE CHAT BOX -->
<div class="container-fluid px-4">
    <div class="chat-container">

        <div class="chat-header">Chat with: <?= htmlspecialchars($currentUser) ?></div>

        <div id="chatBox"></div>

        <div class="chat-input">
            <input type="text" id="message" placeholder="Type a message...">
            <button onclick="sendMessage()">Send</button>
        </div>

    </div>
</div>

<script>
let currentUser = "<?= htmlspecialchars($currentUser) ?>";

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
        })
        .catch(err => console.error("Error loading messages:", err));
}

function sendMessage() {
    let msg = document.getElementById("message").value.trim();
    if (!msg) return;

    fetch("send_message.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "sender=admin&username=" + encodeURIComponent(currentUser) + "&message=" + encodeURIComponent(msg)
    })
    .then(res => res.text())
    .then(resText => {
        if (resText.includes("success")) {
            document.getElementById("message").value = "";
            loadMessages();
        } else {
            console.error("Error sending message:", resText);
        }
    })
    .catch(err => console.error("Error sending message:", err));
}

// Auto load messages every 1 second
setInterval(loadMessages, 1000);
loadMessages();
</script>

</body>
</html>
