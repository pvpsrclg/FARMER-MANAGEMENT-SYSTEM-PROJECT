<?php
// Include database connection
include 'db.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    die("Error: You must log in to access the marketplace.");
}
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Fetch user ID
$sql_user = "SELECT id FROM users WHERE username = $1";
pg_prepare($conn, "fetch_user", $sql_user);
$result_user = pg_execute($conn, "fetch_user", array($username));
if ($row = pg_fetch_assoc($result_user)) {
    $user_id = $row['id'];
} else {
    die("Error: User not found.");
}

// Fetch all products
$sql_products = "SELECT p.*, u.username AS farmer_name FROM products p JOIN users u ON p.farmer_id = u.id ORDER BY p.created_at DESC";
pg_prepare($conn, "fetch_products", $sql_products);
$result_products = pg_execute($conn, "fetch_products", array());

// Check if the query executed successfully
if (!$result_products) {
    die("Error fetching products: " . pg_last_error($conn));
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Marketplace</title>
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
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        input, button {
            margin-top: 10px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background: #28a745;
            color: black;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #218838;
        }
        .products {
            margin-top: 20px;
            text-align: left;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .product-card {
            background: rgba(255, 255, 255, 0.3);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            flex: 1 1 calc(20% - 20px); /* 5 cards per row by default */
            max-width: 220px; 
            min-width: 180px; /* Ensure it adapts well */
            
        }
        .product-card h4 {
            margin: 10px 0;
            color: black;
        }
        .product-card p {
            margin: 5px 0;
            color: black;
        }
        .product-card button {
            width: 100%;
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
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Responsive Layout */
        @media (max-width: 1200px) {
            .product-card { flex: 1 1 calc(25% - 20px); } /* 4 per row */
        }
        @media (max-width: 900px) {
            .product-card { flex: 1 1 calc(33.33% - 20px); } /* 3 per row */
        }
        @media (max-width: 600px) {
            .product-card { flex: 1 1 calc(50% - 20px); } /* 2 per row */
        }
        @media (max-width: 400px) {
            .product-card { flex: 1 1 calc(100% - 20px); } /* 1 per row */
        }
    </style>
</head>
<body>

<a href="dealer_dashboard.php" class="back-btn">⬅ Back</a>

<div class="container">
    <h2>Marketplace</h2>

    <?php if ($role === 'farmer') { ?>
        <h3>Add a Product</h3>
        <form method="POST">
            <input type="text" name="product_name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Price (₹)" step="0.01" required>
            <input type="number" name="quantity" placeholder="Quantity" min="1" required>
            <button type="submit">Add Product</button>
        </form>
    <?php } ?>

    <div class="products">
        <?php while ($row = pg_fetch_assoc($result_products)) { ?>
            <div class="product-card">
                <h4><?php echo $row['name']; ?></h4>
                <p>₹<?php echo $row['price']; ?> | Available: <?php echo isset($row['quantity']) ? $row['quantity'] : 'N/A'; ?></p>
                <p><em>By <?php echo $row['farmer_name']; ?></em></p>
                <?php if ($role === 'dealer') { ?>
                    <form id="orderForm" action="order.php" method="POST">
    <input type="hidden" name="product_id" id="product_id">
</form>

<script>
    function orderProduct(id) {
        if (confirm("Are you sure you want to order this product?")) {
            document.getElementById("product_id").value = id;
            document.getElementById("orderForm").submit();
        }
    }
</script>

                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
