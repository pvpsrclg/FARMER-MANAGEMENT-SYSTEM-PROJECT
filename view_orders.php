<?php
include 'db.php';

// Fetch orders from PostgreSQL
$sql = "SELECT orders.id, users.username AS dealer_name, orders.total_price, orders.order_status, orders.created_at 
        FROM orders
        JOIN users ON orders.dealer_id = users.id";  // ✅ Fetch dealer name from `users` table
$result = pg_query($conn, $sql);

// Check for errors
if (!$result) {
    die("Error fetching orders: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Orders</title>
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

        h2 {
            color: black;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 90%;
            min-width: 700px;
            min-height: auto;
            overflow-x: auto;
            overflow-y: auto;
        }

        table {
            table-layout: fixed;
            width: 100%;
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
<a href="farmer_dashboard.php" class="back-btn">⬅ Back</a>
    <h2>View Orders</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Dealer</th>  <!-- ✅ Changed from 'Customer' -->
            <th>Total Amount (₹)</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['dealer_name']; ?></td>  <!-- ✅ Fetch dealer name -->
                <td><?php echo $row['total_price']; ?></td>  <!-- ✅ Correct column name -->
                <td><?php echo $row['order_status']; ?></td> <!-- ✅ Correct column name -->
                <td><?php echo $row['created_at']; ?></td>   <!-- ✅ Correct column name -->
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
