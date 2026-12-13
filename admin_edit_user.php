<?php
include 'db.php';
session_start();

// ✅ Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("⚠️ Access Denied. <a href='login.php'>Login</a>");
}

// ✅ Check if user ID is provided
if (!isset($_GET['id'])) {
    die("⚠️ Error: No user ID provided.");
}

$user_id = intval($_GET['id']); // Convert to integer for security

// ✅ Fetch user details
$result = pg_query_params($conn, "SELECT * FROM users WHERE id = $1", [$user_id]);

if (!$result || pg_num_rows($result) == 0) {
    die("⚠️ Error: User not found.");
}

$user = pg_fetch_assoc($result);

// ✅ Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // ✅ Update user in the database
    if (!in_array($role, ['admin', 'farmer', 'dealer'], true)) {
        die("⚠️ Invalid role.");
    }
    $update_result = pg_query_params(
        $conn,
        "UPDATE users SET username = $1, email = $2, role = $3 WHERE id = $4",
        [$username, $email, $role, $user_id]
    );

    if ($update_result) {
        echo "✅ User updated successfully!";
        header("refresh:2;url=admin_manage_users.php"); // Redirect after 2 seconds
        exit;
    } else {
        echo "❌ Error updating user: " . pg_last_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; padding: 20px; border: 1px solid #ccc; background: #f9f9f9; }
        label { font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 10px; }
        button { background: green; color: white; padding: 10px; border: none; cursor: pointer; }
        button:hover { background: darkgreen; }
    </style>
</head>
<body>
    <h2>📝 Edit User</h2>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
            <option value="dealer" <?= ($user['role'] == 'dealer') ? 'selected' : '' ?>>Dealer</option>
            <option value="farmer" <?= ($user['role'] == 'farmer') ? 'selected' : '' ?>>Farmer</option>
        </select>

        <button type="submit">Update User</button>
    </form>
</body>
</html>
