<?php
include 'db.php';
session_start();

// ✅ Ensure user is logged in
if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    die("⚠️ Unauthorized Access. (Check Session)");
}

// ✅ Only admins can delete products
if ($_SESSION['role'] !== 'admin') {
    die("⚠️ Unauthorized Access. (Only Admins Allowed)");
}

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ✅ Ensure product_id is valid
if ($product_id <= 0) {
    die("⚠️ Invalid Product ID.");
}

// ✅ Delete query (Admin can delete any product)
$query = "DELETE FROM products WHERE id = $1";
$result = pg_query_params($conn, $query, [$product_id]);

if ($result) {
    echo "✅ Product deleted successfully.";
} else {
    echo "❌ Error deleting product: " . pg_last_error($conn);
}

// ✅ Back Button
echo '<br><a href="admin_manage_products.php">⬅️ Back to Product Management</a>';
?>
