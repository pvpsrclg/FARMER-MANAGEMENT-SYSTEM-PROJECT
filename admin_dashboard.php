<?php
include 'db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Error: Admin not logged in.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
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
            max-width: 80%;
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 60vh; /* Ensure enough height */
        }

        h2 {
            color: black;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .dashboard-menu {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .menu-item {
            width: 200px;
            height: 280px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 10px rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.4s ease-in-out;
            position: relative;
        }

        .menu-item:hover {
            transform: scale(1.05);
        }

        a{
            text-decoration: none;
        }
        

        .logout-btn {
            margin-top: auto;  /* Pushes it down */
            background: rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            backdrop-filter: blur(5px);
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .my-orders {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/orders.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .manage-users {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/view-orders.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .earnings {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/earning.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .manage-products {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/add-product.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .reports {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/messages.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }


    </style>
</head>
<body>

<div class="container">
    <h2>Admin Dashboard</h2>
    <div class="dashboard-menu">
        <a href="admin_manage_orders.php" class="menu-item my-orders">📦 Manage Orders</a>
        <a href="admin_manage_users.php" class="menu-item manage-users">👤 Manage Users</a>
        <a href="admin_earnings.php" class="menu-item earnings">💰 Earnings</a>
        <a href="admin_manage_products.php" class="menu-item manage-products">🛒 Manage Products</a>
        <a href="reports.php" class="menu-item reports">📊 Reports</a>
    </div>
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
</div>

</body>
</html>
