<?php
include 'db.php';
session_start();

// Ensure farmer is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'farmer') {
    die("Error: Farmer not logged in.");
}

$farmer_username = $_SESSION['username'];

// Get farmer ID
$sql_farmer = "SELECT id FROM users WHERE username = $1";
$stmt_farmer = pg_prepare($conn, "fetch_farmer_id", $sql_farmer);
$result_farmer = pg_execute($conn, "fetch_farmer_id", array($farmer_username));

if ($row = pg_fetch_assoc($result_farmer)) {
    $farmer_id = $row['id'];
} else {
    die("Error: Farmer ID not found.");
}

// Fetch messages
$sql = "SELECT m.*, u.username AS dealer_name 
        FROM messages m 
        JOIN users u ON m.dealer_id = u.id 
        WHERE m.farmer_id = $1 
        ORDER BY m.created_at DESC";

$stmt = pg_prepare($conn, "fetch_messages", $sql);
$result = pg_execute($conn, "fetch_messages", array($farmer_id));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dealer Messages</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/index.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            z-index: -1;
        }
        .container {
            max-width: 90%;
            min-width: 700px;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        h2 {
            color: black;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.2);
            text-align: center;
            color: #333;
        }
        th {
            background: rgba(255, 255, 255, 0.8);
            font-weight: bold;
        }
        .reply-btn {
            background: #007bff;
            color: white;
            padding: 8px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .reply-btn:hover {
            background: #0056b3;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.3);
            padding: 8px 15px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            backdrop-filter: blur(5px);
            transition: 0.3s;
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>

<div class="container">
    <a href="farmer_dashboard.php" class="back-btn">⬅ Back</a>
    <h2>Dealer Messages</h2>
    <table>
        <tr>
            <th>Dealer Name</th>
            <th>Message</th>
            <th>Sent At</th>
            <th>Reply</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['dealer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <button class="reply-btn" onclick="replyMessage(<?php echo $row['dealer_id']; ?>, <?php echo $row['id']; ?>)">Reply</button>
                </td>

            </tr>
        <?php } ?>
    </table>
</div>

<script>
function replyMessage(dealer_id, message_id) {
    if (!dealer_id || !message_id || message_id === "undefined") {
        alert("Error: Missing dealer ID or message ID.");
        return;
    }

    let reply = prompt("Enter your reply:");
    if (reply) {
        let form = document.createElement("form");
        form.method = "POST";
        form.action = "send_reply.php";

        let dealerInput = document.createElement("input");
        dealerInput.type = "hidden";
        dealerInput.name = "dealer_id";
        dealerInput.value = dealer_id;

        let messageIdInput = document.createElement("input");
        messageIdInput.type = "hidden";
        messageIdInput.name = "message_id";
        messageIdInput.value = message_id;

        let replyInput = document.createElement("input");
        replyInput.type = "hidden";
        replyInput.name = "reply";
        replyInput.value = reply;

        form.appendChild(dealerInput);
        form.appendChild(messageIdInput);
        form.appendChild(replyInput);

        document.body.appendChild(form);
        form.submit();
    }
}

</script>


</body>
</html>
