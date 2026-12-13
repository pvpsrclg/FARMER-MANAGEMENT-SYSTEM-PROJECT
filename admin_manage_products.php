<?php
include 'db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch products from the database
$query = "SELECT * FROM products";
$result = pg_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Products - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('./assets/index.jpg') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            backdrop-filter: blur(10px);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            box-shadow: 0px 0px 10px gray;
            margin-top: 20px;
            border-radius: 5px;
        }
        h2 {
            text-align: center;
            color: #333;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
            font-weight: 400;
        }
        th {
            background: #333;
            color: white;
            font-weight: 500;
        }
        a {
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            background: #007BFF;
            border-radius: 5px;
            display: inline-block;
            margin: 5px;
            font-weight: 500;
        }
        a:hover {
            background: #0056b3;
        }
        .menu-item {
            display: block;
            margin: 10px 0;
            padding: 10px;
            text-align: center;
            background: #333;
            color: white;
            border-radius: 5px;
            font-weight: 500;
        }
        .menu-item:hover {
            background: #555;
        }
        button {
            padding: 7px 15px;
            border: none;
            background: #28a745;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 500;
        }
        button:hover {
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
    <a href="admin_dashboard.php" class="back-btn">⬅ Back</a>
        <h2>Manage Products</h2>
        <a href="add_product.php">➕ Add New Product</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
            <?php
            while ($row = pg_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['category']}</td>
                    <td>₹{$row['price']}</td>
                    <td>{$row['stock']}</td>
                    <td>
                        
                        <a href='admin_delete_product.php?id={$row['id']}' style='background: #dc3545;'>🗑 Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>
