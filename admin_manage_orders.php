<?php
include 'db.php';
session_start();

// ✅ Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("⚠️ Access Denied. <a href='login.php'>Login</a>");
}

// ✅ Fetch Orders
$sql = "SELECT * FROM orders";
$result = pg_query($conn, $sql);

if (!$result) {
    die("⚠️ Error Fetching Orders: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Manage Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        *{
            font-family: 'Poppins', sans-serif;
        }
        body {
            font-family: Arial, sans-serif;
            background: url('./assets/index.jpg') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            backdrop-filter: blur(10px);
            margin: 20px;
            padding: 20px;
        }
        h2 {
            color: #333;
            text-align: center;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            background: rgba(255, 255, 255, 0.3);
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.3);
        }
        form {
            margin: 0;
        }
        select, button {
            padding: 5px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #28a745;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background-color: #218838;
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
    <h2>📦 Manage Orders</h2>
    <a href="admin_dashboard.php" class="back-btn">⬅ Back</a>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Dealer ID</th>
            <th>Farmer ID</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['id']); ?></td>
                <td><?= htmlspecialchars($row['dealer_id']); ?></td>
                <td><?= htmlspecialchars($row['farmer_id']); ?></td> 
                <td><?= isset($row['order_status']) ? htmlspecialchars($row['order_status']) : 'Pending'; ?></td>

                <td>
                    <form method="POST" action="admin_update_order.php">
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($row['id']); ?>">
                        <select name="status" required>
                            <option value="Pending" <?= (isset($row['status']) && $row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Delivered" <?= (isset($row['status']) && $row['status'] == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
