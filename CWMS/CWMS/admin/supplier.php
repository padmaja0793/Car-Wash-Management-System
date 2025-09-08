<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Dashboard</title>
    <link rel="stylesheet" href="styles1.css">
</head>
<body>
    <header>
        <h1>Supplier Dashboard</h1>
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
        <section id="supplier-details">
            <h2>Supplier Details</h2>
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

            // Fetch supplier details from the database
            $sql = "SELECT id, name, contact_person, email, phone_number FROM suppliers";
            $result = $conn->query($sql);

            // Display supplier details in a table
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Contact Person</th><th>Email</th><th>Phone Number</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['contact_person']}</td><td>{$row['email']}</td><td>{$row['phone_number']}</td></tr>";
                }
                echo "</table>";
            } else {
                echo "No suppliers found.";
            }

            // Close the database connection
            $conn->close();
            ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2023 Supplier Dashboard. All rights reserved.</p>
    </footer>
</body>
</html>
