<?php
session_start();

// Ensure farmer is logged in
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'farmer') {
    die("Error: Farmer not logged in. <a href='login.php'>Login Here</a>");
}

include 'db.php';

$farmer_id = $_SESSION['id']; // Get logged-in farmer's ID

// Fetch earnings for the farmer
$result = pg_query_params($conn, "SELECT * FROM earnings WHERE farmer_id = $1 ORDER BY date DESC", [$farmer_id]);

// Fetch total earnings
$total_result = pg_query_params($conn, "SELECT SUM(amount) AS total_earnings FROM earnings WHERE farmer_id = $1", [$farmer_id]);
$total_row = pg_fetch_assoc($total_result);
$total_earnings = $total_row['total_earnings'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Farmer Earnings</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/index.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh; 
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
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

        .earnings-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 300px;
        }

        h2 {
            color: black;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 80%;
            min-width: 700px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
            color: #333;
        }

        th {
            background: green;
            color: white;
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

<a href="farmer_dashboard.php" class="back-btn">⬅ Back</a>

<div class="earnings-box">
    <h2>Total Earnings</h2>
    <h1>₹<?php echo number_format($total_earnings, 2); ?></h1>
</div>

<h2>Earnings History</h2>
<div class="container">
    <table>
        <tr>
            <th>Transaction ID</th>
            <th>Amount (₹)</th>
            <th>Date</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['date']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
