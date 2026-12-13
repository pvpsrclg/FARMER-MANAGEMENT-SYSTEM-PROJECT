<?php
session_start();
include 'db.php';

// Ensure dealer is logged in
if (!isset($_SESSION['dealer_id'])) {
    die("Error: Dealer not logged in.");
}

$dealer_id = $_SESSION['dealer_id'];

// Check if form data exists
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['farmer_id'])) {
    $farmer_id = $_POST['farmer_id'];
} else {
    die("Error: Missing farmer ID.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Send Message</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 10px;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Send Message to Farmer</h2>
    <form action="process_message.php" method="POST">
        <input type="hidden" name="farmer_id" value="<?php echo $farmer_id; ?>">
        <textarea name="message" placeholder="Type your message here..." required></textarea>
        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>
