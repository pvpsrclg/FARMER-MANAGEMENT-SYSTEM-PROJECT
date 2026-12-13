<?php
session_start(); // ✅ Always start the session at the very top
include 'db.php'; // ✅ Ensure this correctly connects to PostgreSQL

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ✅ Prepare query to fetch user details safely
    $sql = "SELECT id, username, password, role FROM users WHERE username = $1";
    $stmt = pg_prepare($conn, "get_user", $sql);

    if (!$stmt) {
        die("Error preparing statement: " . pg_last_error($conn));
    }

    $result = pg_execute($conn, "get_user", array($username));

    if (!$result) {
        die("Error executing query: " . pg_last_error($conn));
    }

    if (pg_num_rows($result) > 0) {
        $user = pg_fetch_assoc($result);
        
        // ✅ Verify hashed password
        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];  // ✅ Store common user ID
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // ✅ Store role

            // ✅ Store role-specific ID (Farmer/Dealer)
            if ($user['role'] == 'farmer') {
                $_SESSION['farmer_id'] = $user['id'];
            }
            if ($user['role'] == 'dealer') {
                $_SESSION['dealer_id'] = $user['id'];
            }

            // ✅ Redirect based on role
            if ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } elseif ($user['role'] == 'farmer') {
                header("Location: farmer_dashboard.php");
            } elseif ($user['role'] == 'dealer') {
                header("Location: dealer_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid password!'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.location.href='login.php';</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: url('./assets/index.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(10px);
        }
        .container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 400px;
        }
        h2 { color: #333; margin-bottom: 15px; font-weight: 600; }
        input {
            width: 100%; padding: 10px; margin: 8px 0; border: none;
            border-radius: 8px; background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px); outline: none;
        }
        input::placeholder { color: #555; }
        input[type="submit"] {
            background: #FF9800; color: white; border: none; cursor: pointer;
            font-size: 16px; font-weight: 600;
        }
        input[type="submit"]:hover { background: #E68900; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
