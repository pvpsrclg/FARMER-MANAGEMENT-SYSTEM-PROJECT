<?php
include 'db.php';
session_start();

// Ensure dealer is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'dealer') {
    die("Error: Dealer not logged in.");
}

// Check if product_id is received
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $dealer_username = $_SESSION['username']; 

    // ✅ Fetch dealer ID from `users` table
    $dealer_result = pg_query_params($conn, "SELECT id FROM users WHERE username = $1 AND role = 'dealer'", [$dealer_username]);

    if (!$dealer_result || pg_num_rows($dealer_result) == 0) {
        die("Error: Dealer not found in users table.");
    }

    $dealer = pg_fetch_assoc($dealer_result);
    $dealer_id = $dealer['id'];

    // ✅ Fetch product details (including `farmer_id`)
    $product_result = pg_query_params($conn, "SELECT price, farmer_id FROM products WHERE id = $1", [(int)$product_id]);

    if (!$product_result || pg_num_rows($product_result) == 0) {
        die("Error: Product not found.");
    }

    $product = pg_fetch_assoc($product_result);
    $price = $product['price'];
    $farmer_id = $product['farmer_id']; // ✅ Get farmer_id from product

    if (!$farmer_id) {
        die("Error: No farmer linked to this product.");
    }

    // ✅ Insert order with `dealer_id` and `farmer_id`
    $insert_result = pg_query_params(
        $conn,
        "INSERT INTO orders (dealer_id, farmer_id, total_price, order_status, created_at) VALUES ($1, $2, $3, 'Pending', NOW())",
        [$dealer_id, $farmer_id, $price]
    );

    if ($insert_result) {
        echo "✅ Order placed successfully!";
    } else {
        die("❌ Error inserting order: " . pg_last_error($conn));
    }
} else {
    die("Error: Invalid order request.");
}
?>
