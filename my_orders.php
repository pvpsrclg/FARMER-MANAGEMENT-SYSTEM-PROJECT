<?php
include 'db.php';
session_start();

// Ensure dealer is logged in
if (!isset($_SESSION['dealer_id'])) {
    die("Error: Dealer ID is missing. Please log in again.");
}

// Get the dealer ID
$dealer_id = $_SESSION['dealer_id'];

// Fetch orders placed by the dealer
$sql = "SELECT id, total_price, order_status, created_at FROM orders WHERE dealer_id = $1 ORDER BY created_at DESC";
$result = pg_query_params($conn, $sql, array($dealer_id));

if (!$result) {
    die("Error fetching orders: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Orders</title>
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
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: black;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.2);
            text-align: center;
            color: #333;
        }

        th {
            background: rgba(255, 255, 255, 0.8);
            font-weight: bold;
        }

        .status {
            font-weight: bold;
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
    <h2>My Orders</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Total Price (₹)</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>₹<?php echo $row['total_price']; ?></td>
                <td class="status"><?php echo ucfirst($row['order_status']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
