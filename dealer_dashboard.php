<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'dealer') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dealer Dashboard</title>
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

        .browse-products {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/add-product.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }

        .my-orders {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/view-orders.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .transactions {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/earning.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .contact-farmer {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/messages.jpg');
            background-size: cover; /* Ensures the image covers the card properly */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents image from repeating */
        }
        .support {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/support.jpg');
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
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/add-product.jpg');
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

    <div class="dashboard">🏪 Dealer Dashboard - Welcome, <?php echo $_SESSION['username']; ?></div>

    <div class="container">
        <!-- First Row (5 Cards) -->
        <div class="top-row">
            <div class="card browse-products" onclick="location.href='browse_products.php'">
                <div class="icon">🛍️</div>
                Browse Products
            </div>
            <div class="card my-orders" onclick="location.href='my_orders.php'">
                <div class="icon">📦</div>
                My Orders
            </div>
            <div class="card transactions" onclick="location.href='transactions.php'">
                <div class="icon">💳</div>
                Transactions
            </div>
            <div class="card contact-farmer" onclick="location.href='contact_farmer.php'">
                <div class="icon">📞</div>
                Contact Farmers
            </div>
            <div class="card support" onclick="location.href='dealer_support.php'">
                <div class="icon">📩</div>
                Support & Queries
            </div>
        </div>

       
        <!-- Large Card Below -->
        <div class="card large-card" onclick="location.href='marketplace.php'">
            <div class="icon">🌾</div>
            Explore Marketplace
        </div>
    </div>
    <div class="center-container">
        <button class="logout-btn"><a href="logout.php">Logout</a></button>
    </div>

</body>
</html>
