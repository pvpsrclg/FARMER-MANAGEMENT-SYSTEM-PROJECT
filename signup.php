<?php
// Include database connection
include 'db.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password
    $role = $_POST['role']; // farmer or dealer
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Check if username or email already exists
    $check_sql = "SELECT * FROM users WHERE username = $1 OR email = $2";
    $check_stmt = pg_prepare($conn, "check_user", $check_sql);
    $check_result = pg_execute($conn, "check_user", array($username, $email));

    if (pg_num_rows($check_result) > 0) {
        echo "Error: Username or Email already exists. Please use a different one.";
    } else {
        // Insert data into the users table
        $sql = "INSERT INTO users (name, username, email, password, role, phone, address) 
                VALUES ($1, $2, $3, $4, $5, $6, $7)";
        $stmt = pg_prepare($conn, "insert_user", $sql);
        $result = pg_execute($conn, "insert_user", array($name, $username, $email, $password, $role, $phone, $address));

        if ($result) {
            header("Location: login.php"); // Redirect to login page
            exit(); // Stop further execution
        } else {
            echo "Error: " . pg_last_error($conn);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('./assets/index.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(10px); /* Blurs background */
        }

        .container {
            background: rgba(255, 255, 255, 0.2); /* Glassy effect */
            backdrop-filter: blur(15px); /* More blur */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 400px;
        }

        h2 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
            outline: none;
        }

        input::placeholder, textarea::placeholder {
            color: #555;
        }

        input[type="submit"] {
            background: #FF9800;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }

        input[type="submit"]:hover {
            background: #E68900;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Signup</h2>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required><br>
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>

            <select name="role">
                <option value="farmer">Farmer</option>
                <option value="dealer">Dealer</option>
            </select><br>

            <input type="text" name="phone" placeholder="Phone"><br>
            <textarea name="address" placeholder="Address"></textarea><br>
            <input type="submit" value="Signup">
        </form>
    </div>
</body>
</html>
