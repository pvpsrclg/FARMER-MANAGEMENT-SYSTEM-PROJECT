<?php
session_start();
include 'db.php';

// Ensure dealer is logged in
if (!isset($_SESSION['dealer_id'])) {
    die("Error: Dealer not logged in.");
}

$dealer_id = $_SESSION['dealer_id'];

// Validate form data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['farmer_id']) && isset($_POST['message'])) {
    $farmer_id = trim($_POST['farmer_id']);
    $message = trim($_POST['message']);

    if (empty($message)) {
        die("Error: Message cannot be empty.");
    }

    // Insert message into the database
    $sql_insert = "INSERT INTO messages (dealer_id, farmer_id, message, created_at) VALUES ($1, $2, $3, NOW())";
    $stmt = pg_prepare($conn, "send_message", $sql_insert);
    $result = pg_execute($conn, "send_message", array($dealer_id, $farmer_id, $message));

    if ($result) {
        echo "<script>alert('Message sent successfully!'); window.location.href='contact_farmer.php';</script>";
    } else {
        die("Error sending message: " . pg_last_error());
    }
} else {
    die("Error: Missing farmer ID or message.");
}
?>
