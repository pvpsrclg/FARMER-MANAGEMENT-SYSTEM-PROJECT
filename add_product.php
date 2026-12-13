<?php
session_start();
include 'db.php';

// Only logged-in farmers or admins can add products
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['farmer', 'admin'], true)) {
    die("Access denied. <a href='login.php'>Login</a>");
}

$allowed_categories = ['vegetable', 'fruit', 'grains', 'milk'];
$allowed_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price    = $_POST['price'] ?? '';
    $stock    = $_POST['stock'] ?? '';

    // Validate input
    if ($name === '' || !in_array($category, $allowed_categories, true)
        || !is_numeric($price) || $price < 0 || !ctype_digit((string)$stock)) {
        die("Invalid input. <a href='add_product.php'>Go back</a>");
    }

    // Validate and store the image under a random name
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Image upload failed. <a href='add_product.php'>Go back</a>");
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
    if (!isset($allowed_types[$mime]) || $_FILES['image']['size'] > 2 * 1024 * 1024) {
        die("Only JPG, PNG or WEBP images up to 2 MB are allowed. <a href='add_product.php'>Go back</a>");
    }
    $image_name = bin2hex(random_bytes(8)) . '.' . $allowed_types[$mime];

    if (move_uploaded_file($_FILES['image']['tmp_name'], 'assets/' . $image_name)) {
        // Prepared statement prevents SQL injection; farmer_id links the product to its farmer
        $farmer_id = $_SESSION['role'] === 'farmer' ? $_SESSION['id'] : null;
        $result = pg_query_params(
            $conn,
            "INSERT INTO products (farmer_id, name, category, price, stock, image) VALUES ($1, $2, $3, $4, $5, $6)",
            [$farmer_id, $name, $category, $price, $stock, $image_name]
        );

        if ($result) {
            echo "<script>alert('Product added successfully!'); window.location='manage_products.php';</script>";
        } else {
            error_log('Add product failed: ' . pg_last_error($conn));
            echo "Could not add the product. Please try again.";
        }
    } else {
        echo "<script>alert('Failed to upload image!');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/index.jpg') no-repeat center center/cover;
            backdrop-filter: blur(10px);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            color: black;
        }
        .container {
            font-family: 'Poppins', sans-serif;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 90%;
            max-width: 400px;
            color: black;
        }
        h2 {
            color: black;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }
        input, select {
            color: black;
            font-family: 'Poppins', sans-serif;
            width: 95%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: none;
            outline: none;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.2);
            
        }
        input[type="file"] {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px;
            color: black;
        }
        .btn {
            font-family: 'Poppins', sans-serif;
            width: 100%;
            padding: 10px;
            background: rgba(255, 255, 255, 0.3);
            border: none;
            cursor: pointer;
            color: black;
            border-radius: 5px;
            font-size: 18px;
            transition: 0.3s;
        }
        .btn:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        .back-button {
            font-family: 'Poppins', sans-serif;
            background: rgba(255, 255, 255, 0.2); /* Glassy effect */
            backdrop-filter: blur(10px);
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: 600;
            color: black;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
            margin: 10px;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.4);
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Add New Product</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Vegetables">Vegetables</option>
            <option value="Fruits">Fruits</option>
            <option value="Grains">Grains</option>
            <option value="Milk">Milk</option>
        </select>
        <input type="number" name="price" placeholder="Price (₹)" required>
        <input type="number" name="stock" placeholder="Stock Quantity" required>
        <input type="file" name="image" required>
        <button type="submit" class="btn">Add Product</button>
        <button onclick="history.back()" class="back-button">🔙 Back</button>

    </form>
</div>

</body>
</html>
