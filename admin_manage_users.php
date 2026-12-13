<?php
include 'db.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access Denied. <a href='login.php'>Login</a>");
}
$result = pg_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Manage Users</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background: url('assets/index.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            backdrop-filter: blur(10px);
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
        <h2>👤 Manage Users</h2>
        <a href="admin_dashboard.php" class="back-btn">⬅ Back</a>
        <table>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr>
            <?php while ($row = pg_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['role']; ?></td>
                    <td>
                        <a href="admin_edit_user.php?id=<?= $row['id']; ?>">Edit</a>
                        <a href="admin_delete_user.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete user?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    
</body>
</html>
