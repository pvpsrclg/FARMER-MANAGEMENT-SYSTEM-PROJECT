<?php
session_start();
include 'db.php';

// Ensure dealer is logged in
if (!isset($_SESSION['dealer_id'])) {
    die("Error: Dealer not logged in. Please log in again.");
}

$dealer_id = $_SESSION['dealer_id'];

// Fetch farmers from the database
$sql = "SELECT id, name, phone, email, address FROM users WHERE role = 'farmer'";
$result = pg_query($conn, $sql);
if (!$result) {
    die("Error fetching farmers: " . pg_last_error());
}



$dealer_id = $_SESSION['dealer_id'];

$sql_messages = "SELECT m.id, 
                        u.name AS farmer_name, 
                        m.message, 
                        r.reply_message, 
                        r.created_at 
                 FROM messages m
                 JOIN users u ON m.farmer_id = u.id
                 LEFT JOIN replies r ON m.id = r.message_id
                 WHERE m.dealer_id = $1
                 ORDER BY r.created_at DESC";


// 🔹 Prepare and execute query safely
$stmt_messages = pg_prepare($conn, "fetch_messages", $sql_messages);

if (!$stmt_messages) {
    die("Error preparing statement: " . pg_last_error($conn));
}

$result_messages = pg_execute($conn, "fetch_messages", array($dealer_id));

if (!$result_messages) {
    die("Error fetching messages: " . pg_last_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Farmers & Inbox</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/index.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            backdrop-filter: blur(10px);
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            width: 90%;
            
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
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
        .msg-btn {
            background: #28a745;
            color: white;
            padding: 8px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .msg-btn:hover {
            background: #218838;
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

<a href="dealer_dashboard.php" class="back-btn">⬅ Back</a>

<!-- Contact Farmers Section -->
<div class="container">
    <h2>Contact Farmers</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Location</th>
            <th>Action</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td>
                    <form action="send_message.php" method="POST">
                        <input type="hidden" name="farmer_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="msg-btn">Send Message</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<!-- Inbox Section -->
<div class="container">
    <h2>Inbox (Replies from Farmers)</h2>
    
    <table>
        <tr>
            <th>Farmer</th>
            <th>Message</th>
            <th>Reply</th>
            <th>Sent At</th>
        </tr>
        <?php while ($msg = pg_fetch_assoc($result_messages)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($msg['farmer_name']); ?></td>
                <td><?php echo htmlspecialchars($msg['message']); ?></td>
                <td><?php echo isset($msg['reply_message']) && $msg['reply_message'] !== '' ? htmlspecialchars($msg['reply_message']) : 'No reply yet'; ?></td>

                <td><?php echo $msg['created_at']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
