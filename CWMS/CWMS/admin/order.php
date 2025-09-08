<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders List</title>
    <link rel="stylesheet" href="styles1.css">
</head>
<body>
    <header>
        <h1>Orders List</h1>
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
        <section id="order-list">
            <h2>List of Orders</h2>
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

            // Fetch order details from the database
            $sql = "SELECT id, product_name, quantity, order_status FROM orders";
            $result = $conn->query($sql);

            // Display orders in a list
            if ($result->num_rows > 0) {
                echo "<ul>";
                while ($row = $result->fetch_assoc()) {
                    echo "<li><strong>ID:</strong> {$row['id']}, <strong>Product:</strong> {$row['product_name']}, <strong>Quantity:</strong> {$row['quantity']}, <strong>Status:</strong> {$row['order_status']}</li>";
                }
                echo "</ul>";
            } else {
                echo "No orders found.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2023 Order Dashboard. All rights reserved.</p>
    </footer>
</body>
</html>