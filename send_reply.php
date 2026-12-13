<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['dealer_id']) || !isset($_POST['message_id']) || !isset($_POST['reply'])) {
        die("Error: Missing required data.");
    }

    $dealer_id = intval($_POST['dealer_id']);
    $message_id = intval($_POST['message_id']);
    $reply_message = trim($_POST['reply']);

    if ($dealer_id <= 0 || $message_id <= 0 || empty($reply_message)) {
        die("Error: Invalid input values.");
    }

    // Insert reply into database
    $sql_insert = "INSERT INTO replies (message_id, farmer_id, dealer_id, reply_message, created_at) VALUES ($1, $2, $3, $4, NOW())";
    $stmt = pg_prepare($conn, "send_reply", $sql_insert);
    $result = pg_execute($conn, "send_reply", array($message_id, $_SESSION['farmer_id'], $dealer_id, $reply_message));

    if ($result) {
        echo "<script>alert('Reply sent successfully!'); window.location.href='messages.php';</script>";
    } else {
        die("Error sending reply: " . pg_last_error());
    }
}
