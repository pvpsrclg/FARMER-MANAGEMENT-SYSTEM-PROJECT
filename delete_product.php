<?php
include 'db.php';
session_start();

// ✅ Ensure user is logged in
if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    die("⚠️ Unauthorized Access. (Check Session)");
}

// ✅ Only farmers can delete products
if ($_SESSION['role'] !== 'farmer') {
    die("⚠️ Unauthorized Access. (Only Farmers Allowed)");
}

$user_id = $_SESSION['id']; // ✅ Corrected session variable
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ✅ Ensure product_id is valid
if ($product_id <= 0) {
    die("⚠️ Invalid Product ID.");
}

// ✅ Delete query (Use 'id' for user and 'farmer_id' in products table)
$query = "DELETE FROM products WHERE id = $1 AND farmer_id = $2";
$result = pg_query_params($conn, $query, [$product_id, $user_id]);

if ($result) {
    echo "✅ Product deleted successfully.";
} else {
    echo "❌ Error deleting product: " . pg_last_error($conn);
}

// ✅ Back Button
echo '<br><a href="manage_products.php">⬅️ Back to Product Management</a>';
?>
