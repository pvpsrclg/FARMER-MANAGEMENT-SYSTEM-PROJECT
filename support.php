<?php
// Include database connection
include 'db.php';
session_start();

// Check if the farmer is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'farmer') {
    die("Error: Farmer not logged in.");
}

// Fetch farmer ID
$farmer_username = $_SESSION['username'];
$sql_farmer = "SELECT id FROM users WHERE username = $1 AND role = 'farmer'";
$stmt_farmer = pg_prepare($conn, "fetch_farmer", $sql_farmer);
$result_farmer = pg_execute($conn, "fetch_farmer", array($farmer_username));

if ($row = pg_fetch_assoc($result_farmer)) {
    $farmer_id = $row['id'];
} else {
    die("Error: Farmer ID not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['message'])) {
    $message_text = trim($_POST['message']);

    if (!empty($message_text)) {
        $sql_insert = "INSERT INTO support (farmer_id, message_text, created_at) VALUES ($1, $2, NOW())";
        $stmt_insert = pg_prepare($conn, "insert_support", $sql_insert);
        $result_insert = pg_execute($conn, "insert_support", array($farmer_id, $message_text));

        if ($result_insert) {
            echo "<script>alert('Support request sent successfully!'); window.location.href='support.php';</script>";
        } else {
            die("Error sending support request: " . pg_last_error($conn));
        }
    } else {
        echo "<script>alert('Message cannot be empty!');</script>";
    }
}

// Fetch previous support messages
$sql_messages = "SELECT * FROM support WHERE farmer_id = $1 ORDER BY created_at DESC";
$stmt_messages = pg_prepare($conn, "fetch_support", $sql_messages);
$result_messages = pg_execute($conn, "fetch_support", array($farmer_id));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Support</title>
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
            flex-direction: column;
        }
        .container {
            width: 60%;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            margin-top: 10px;
            padding: 10px 15px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background: #218838;
        }
        .message-box {
            margin-top: 20px;
            text-align: left;
        }
        .message {
            background: #f1f1f1;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.3);
            padding: 8px 15px;
            text-decoration: none;
            color: #333;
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

<a href="farmer_dashboard.php" class="back-btn">⬅ Back</a>

<div class="container">
    <h2>Support</h2>
    <form method="POST">
        <textarea name="message" placeholder="Enter your message..."></textarea>
        <button type="submit">Send</button>
    </form>

    <div class="message-box">
        <h3>Previous Messages</h3>
        <?php while ($row = pg_fetch_assoc($result_messages)) { ?>
            <div class="message">
                <strong>Sent on:</strong> <?php echo $row['created_at']; ?><br>
                <?php echo $row['message_text']; ?>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
