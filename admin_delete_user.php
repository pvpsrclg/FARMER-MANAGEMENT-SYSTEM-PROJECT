<?php
include 'db.php';
session_start();

// ✅ Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("⚠️ Access Denied. <a href='login.php'>Login</a>");
}

// ✅ Check if user ID is provided
if (!isset($_GET['id'])) {
    die("⚠️ Error: No user ID provided.");
}

$user_id = intval($_GET['id']); // Convert to integer for security

// ✅ Delete user from the database
$result = pg_query_params($conn, "DELETE FROM users WHERE id = $1", [$user_id]);

if ($result) {
    echo "✅ User deleted successfully!";
    header("refresh:2;url=admin_manage_users.php"); // Redirect after 2 seconds
    exit;
} else {
    echo "❌ Error deleting user: " . pg_last_error($conn);
}
?>
