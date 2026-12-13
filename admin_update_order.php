<?php
include 'db.php';
session_start();

// ✅ Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("⚠️ Access Denied. <a href='login.php'>Login</a>");
}

// ✅ Check if form data is received
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // ✅ Update order status
    $update_order_query = "UPDATE orders SET order_status = $1 WHERE id = $2";
    $update_order_result = pg_query_params($conn, $update_order_query, [$new_status, $order_id]);

    if (!$update_order_result) {
        die("⚠️ Error: Order update failed. " . pg_last_error($conn));
    }

    // ✅ If status is "Delivered", update earnings table
    if ($new_status === 'Delivered') {
        // Fetch order details
        $fetch_order_query = "SELECT farmer_id, total_price FROM orders WHERE id = $1";
        $order_result = pg_query_params($conn, $fetch_order_query, [$order_id]);

        if (!$order_result || pg_num_rows($order_result) == 0) {
            die("⚠️ Error: Order not found.");
        }

        $order = pg_fetch_assoc($order_result);
        $farmer_id = $order['farmer_id'];
        $amount = $order['total_price'];

        // Insert into earnings table
        $insert_earning_query = "INSERT INTO earnings (farmer_id, amount) VALUES ($1, $2)";
        $insert_earning_result = pg_query_params($conn, $insert_earning_query, [$farmer_id, $amount]);

        if (!$insert_earning_result) {
            die("⚠️ Error: Earnings update failed. " . pg_last_error($conn));
        }
    }

    echo "✅ Order updated successfully!";
    header("Location: admin_manage_orders.php"); // Redirect back to order management page
    exit();
} else {
    die("⚠️ Error: Invalid request.");
}
?>
