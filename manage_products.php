<?php
include 'db.php';

// Fetch products from PostgreSQL
$sql = "SELECT * FROM products";
$result = pg_query($conn, $sql);

// Check for errors
if (!$result) {
    die("Error fetching products: " . pg_last_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/index.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            min-height: 100vh; /* ✅ Allows body to expand if needed */
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }


        body::before {
            content: "";
            position: fixed; /* ✅ Fixes the blur effect */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px); /* ✅ Keeps blur effect fixed */
            z-index: -1; /* Places it behind content */
        }
        h2 {
    color: black; /* ✅ Set text color to black */
    text-align: center; /* ✅ Center align the heading */
    font-size: 24px; /* Optional: Increase font size */
    font-weight: bold; /* Optional: Make it bold */
}


        .container {
            max-width: 90%;
            min-width: 700px;
            min-height: auto; /* Allow auto height */
            overflow-x: auto; /* Horizontal scrolling for small screens */
            overflow-y: auto; /* Prevents content from overflowing */
        }


        table {
            table-layout: fixed; /* Ensures columns don't shift */
            width: 100%; /* Keep the table within the container */
            word-wrap: break-word; /* Prevents content from overflowing */
        }


        th, td {
            padding: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.2);
            text-align: center;
            color: #333; /* Dark text for better visibility */
        }

        th {
            background: rgba(255, 255, 255, 0.8);
            font-weight: bold;
        }


       
        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }
        .delete-btn {
            background: #FF5733;
            color: white;
            padding: 8px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .delete-btn:hover {
            background: #E63E2D;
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
    <h2>Manage Products</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><img src="assets/<?php echo $row['image']; ?>" alt="Product"></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td><button class="delete-btn" onclick="deleteProduct(<?php echo $row['id']; ?>)">Delete</button></td>
            </tr>
        <?php } ?>
    </table>
</div>

<script>
    function deleteProduct(id) {
        if (confirm("Are you sure you want to delete this product?")) {
            window.location.href = "delete_product.php?id=" + id;
        }
    }
</script>

</body>
</html>
