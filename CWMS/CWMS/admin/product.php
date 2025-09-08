<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products List</title>
    <link rel="stylesheet" href="styles1.css">
</head>
<body>
    <header>
        <h1>Products List</h1>
    </header>
    <nav>
        <ul>
            <li><a href="CDashboard.php">Home</a></li>
            <li><a href="supplier.php">Suppliers</a></li>
            <li><a href="product.php">Products</a></li>
            <li><a href="order.php">Orders</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <section id="product-list">
            <h2>List of Products</h2>
            <?php
            // Establish a database connection (mysqli example)
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "cwmsdb";

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check the connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch product details from the database
            $sql = "SELECT id, name, price, description FROM products";
            $result = $conn->query($sql);

            // Display products in a list
            if ($result->num_rows > 0) {
                echo "<ul>";
                while ($row = $result->fetch_assoc()) {
                    echo "<li><strong>ID:</strong> {$row['id']}, <strong>Name:</strong> {$row['name']}, <strong>Price:</strong> {$row['price']}, <strong>Description:</strong> {$row['description']}</li>";
                }
                echo "</ul>";
            } else {
                echo "No products found.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2023 Product Dashboard. All rights reserved.</p>
    </footer>
</body>
</html>
