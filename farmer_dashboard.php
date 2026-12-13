<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'farmer') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Farmer Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('./assets/index.jpg') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            backdrop-filter: blur(10px);
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .dashboard {
            text-align: center;
            color: #111;
            margin-bottom: 20px;
            font-size: 26px;
            font-weight: 600;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 90%;
        }

        .top-row {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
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

        .card:hover {
            
            transform: scale(1.05);
        }

        /* Background Images */
        .add-product {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/add-product.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }

        .manage-product {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/manage-product.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .view-orders  {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/view-orders.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .earning {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/earning.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .messages {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/messages.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
    
        


        .large-card {
            width: 75%;
            height: 150px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
            background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('assets/support.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }

        .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2); /* Transparent glass effect */
            backdrop-filter: blur(10px); /* Blurred background */
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block; /* Makes it a block element */
            margin: 20px auto; /* Centers horizontally */
            text-align: center;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        a{
            text-decoration:none;
            color: white;s
        }

    </style>
</head>
<body>

    <div class="dashboard">👨‍🌾 Farmer Dashboard - Welcome, <?php echo $_SESSION['username']; ?></div>

    <div class="container">
        <!-- First Row (5 Cards) -->
        <div class="top-row">
            <div class="card add-product" onclick="location.href='add_product.php'">
                
                Add Product 📦
            </div>
            <div class="card manage-product" onclick="location.href='manage_products.php'">
                
                Manage Products 📋
            </div>
            <div class="card view-orders" onclick="location.href='view_orders.php'">
                
                View Orders 📜
            </div>
            <div class="card earning" onclick="location.href='earnings.php'">
                
                Earnings 💰
            </div>
            <div class="card messages" onclick="location.href='messages.php'">
                
                Messages 📩
            </div>
        </div>

        <!-- Large Card Below -->
        <div class="card large-card" onclick="location.href='support.php'">
            
            Support & Help Center 🔧
        </div>
    </div>

    <div class="center-container">
        <button class="logout-btn"><a href="logout.php">Logout</a></button>
    </div>

</body>
</html>
