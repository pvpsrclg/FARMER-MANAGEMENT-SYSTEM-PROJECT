<?php
include 'db.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access Denied. <a href='login.php'>Login</a>");
}

// Fetch orders
$sql = "SELECT * FROM orders";
$result = pg_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>📦 Manage Orders</h2>
        <table>
            <tr>
                <th>Order ID</th><th>User ID</th><th>Status</th><th>Action</th>
            </tr>
            <?php while ($row = pg_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['user_id']; ?></td>
                    <td><?= $row['status']; ?></td>
                    <td>
                        <form method="POST" action="update_order.php">
                            <input type="hidden" name="order_id" value="<?= $row['id']; ?>">
                            <select name="status">
                                <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
