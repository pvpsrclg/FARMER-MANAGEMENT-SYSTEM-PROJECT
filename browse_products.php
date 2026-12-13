<?php
include 'db.php';
session_start();

// Ensure dealer is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'dealer') {
    die("Error: Dealer not logged in.");
}

// Fetch products from the database
$sql = "SELECT * FROM products";
$result = pg_query($conn, $sql);

// Check for errors
if (!$result) {
    die("Error fetching products: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Browse Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/index.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            z-index: -1;
        }

        .container {
            max-width: 90%;
            min-width: 700px;
          
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
        }

        h2 {
            color: black;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
            word-wrap: break-word;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.2);
            text-align: center;
            color: #333;
        }

        th {
            background: rgba(0, 123, 255, 0.8);
            color: white;
            font-weight: bold;
        }

        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .order-btn {
            background: #28a745;
            color: white;
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
        }

        .order-btn:hover {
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

<div class="container">
    <a href="dealer_dashboard.php" class="back-btn">⬅ Back</a>
    <h2>Browse Products</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><img src="assets/<?php echo $row['image']; ?>" alt="Product"></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td><button class="order-btn" onclick="orderProduct(<?php echo $row['id']; ?>)">Order</button></td>
            </tr>
        <?php } ?>
    </table>
</div>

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



</body>
</html>
