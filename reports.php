<?php
include 'db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch total earnings
$earningsQuery = "SELECT SUM(total_price) AS total_earnings FROM orders WHERE order_status = 'Delivered'";
$earningsResult = pg_query($conn, $earningsQuery);

if (!$earningsResult) {
    die("Query Error: " . pg_last_error($conn)); // Show exact error
}

$earningsRow = pg_fetch_assoc($earningsResult);
$totalEarnings = $earningsRow['total_earnings'] ?? 0;


// Fetch total orders
$totalOrdersQuery = "SELECT COUNT(*) AS total_orders FROM orders";
$totalOrdersResult = pg_query($conn, $totalOrdersQuery);
$totalOrdersRow = pg_fetch_assoc($totalOrdersResult);
$totalOrders = $totalOrdersRow['total_orders'] ?? 0;

// Fetch total users
$totalUsersQuery = "SELECT COUNT(*) AS total_users FROM users";
$totalUsersResult = pg_query($conn, $totalUsersQuery);
$totalUsersRow = pg_fetch_assoc($totalUsersResult);
$totalUsers = $totalUsersRow['total_users'] ?? 0;

// Fetch total products
$totalProductsQuery = "SELECT COUNT(*) AS total_products FROM products";
$totalProductsResult = pg_query($conn, $totalProductsQuery);
$totalProductsRow = pg_fetch_assoc($totalProductsResult);
$totalProducts = $totalProductsRow['total_products'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reports - Admin</title>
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
        .report-box {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .box {
            width: 48%;
            background: #007BFF;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .box:nth-child(2) { background: #28a745; }
        .box:nth-child(3) { background: #ffc107; color: black; }
        .box:nth-child(4) { background: #dc3545; }
        .menu-item {
            display: block;
            margin: 10px 0;
            padding: 10px;
            text-align: center;
            background: #333;
            color: white;
            border-radius: 5px;
            font-weight: 500;
            text-decoration: none;
        }
        .menu-item:hover {
            background: #555;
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
<a href="admin_dashboard.php" class="back-btn">⬅ Back</a>
    <div class="container">
        <h2>Admin Reports</h2>
        <div class="report-box">
            <div class="box">📦 Total Orders: <br> <b><?php echo $totalOrders; ?></b></div>
            <div class="box">💰 Total Earnings: <br> <b>₹<?php echo number_format($totalEarnings, 2); ?></b></div>
            <div class="box">👤 Total Users: <br> <b><?php echo $totalUsers; ?></b></div>
            <div class="box">🛒 Total Products: <br> <b><?php echo $totalProducts; ?></b></div>
        </div>
    </div>

</body>
</html>
